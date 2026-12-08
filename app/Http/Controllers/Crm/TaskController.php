<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\CrmScript;
use App\Models\Customer;
use App\Support\WhatsApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TaskController extends Controller
{
    private const KANAL = [
        'whatsapp' => 'WhatsApp', 'telepon' => 'Telepon', 'instagram' => 'Instagram',
        'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'tatap_muka' => 'Tatap muka', 'lainnya' => 'Lainnya',
    ];

    private function historyLine(object $row): string
    {
        $line = \Illuminate\Support\Carbon::parse($row->created_at)->format('d/m H:i')
            . ' · ' . (self::KANAL[$row->kanal] ?? $row->kanal) . ': ' . $row->catatan;

        if ($row->jadwal_berikutnya) {
            $line .= ' (lanjut ' . \Illuminate\Support\Carbon::parse($row->jadwal_berikutnya)->format('d/m') . ')';
        }

        return $line;
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $journey = config('crm.journey');
        $tab = (string) $request->query('tahap');
        $tab = isset($journey[$tab]) ? $tab : array_key_first($journey);
        $current = $journey[$tab];

        $days = config('crm.follow_up_days');
        $day = (int) $request->query('h');
        $day = in_array($day, $days, true) ? $day : $days[0];

        $stages = $current['scripts'];
        if (! empty($current['follow_up'])) {
            array_unshift($stages, "FU H+{$day}");
        }

        // Script tahap ini dulu, lalu FAQ (tersedia di semua tab)
        $scripts = CrmScript::where('is_active', true)
            ->where(fn ($w) => $w->whereIn('stage', $stages)->orWhere('stage', 'like', 'FAQ%'))
            ->get()
            ->sortBy([
                fn ($a, $b) => (array_search($a->stage, $stages) === false) <=> (array_search($b->stage, $stages) === false),
                fn ($a, $b) => array_search($a->stage, CrmScript::STAGES) <=> array_search($b->stage, CrmScript::STAGES),
                ['mode', 'asc'],
                ['id', 'asc'],
            ])->values();

        // Filter customer sesuai tahap; dipakai juga untuk jumlah di tiap tab
        // Nama tabel dibungkus lewat koneksi agar prefix/schema ikut terpakai
        $inputs = DB::getQueryGrammar()->wrapTable('zhpicture.crm_task_inputs');

        $inStage = function (array $stage) use ($days, $day) {
            $level = '(' . Customer::levelSql() . ')';
            $marks = implode(',', array_map('intval', $stage['levels']));
            $query = Customer::query();
            $query->whereRaw("{$level} IN ({$marks})");

            if (! empty($stage['follow_up'])) {
                // Jendela H+n: dari hari ke-n sampai sebelum jadwal berikutnya
                $since = '(CAST(? AS date) - CAST(' . Customer::lastTransactionSql() . ' AS date))';
                $today = now('Asia/Jakarta')->toDateString();
                $next = collect($days)->first(fn ($d) => $d > $day);

                $query->whereRaw("{$since} >= ?", [$today, $day]);
                if ($next) {
                    $query->whereRaw("{$since} < ?", [$today, $next]);
                }
            }

            return $query;
        };

        $showLast = $current['show_last_transaction'] ?? true;

        $counts = array_map(fn ($stage) => $inStage($stage)->count(), $journey);

        $model = new Customer;
        $user  = $model->user()->getRelated();

        $phoneColumn = config('crm.user_phone');
        $hasPhone    = $phoneColumn && Schema::hasColumn($user->getTable(), $phoneColumn);
        $fallback    = config('crm.fallback_phone');

        $customers = $inStage($current)
            ->select($model->qualifyColumn('*'))
            ->selectRaw('(' . Customer::levelSql() . ') AS auto_level')
            ->selectRaw(Customer::lastTransactionSql() . ' AS last_transaction')
            ->selectRaw(Customer::lastContactSql() . ' AS last_contact') // sama dengan Last Contact di menu Customer
            ->with('user')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->whereHas('user', fn ($u) => $u->where(fn ($x) => $x
                    ->whereLike('fullname', "%{$q}%")
                    ->when($hasPhone, fn ($y) => $y->orWhereLike($phoneColumn, "%{$q}%"))))
                ->orWhereLike($fallback, "%{$q}%")))
            // Yang sudah diinput manual di tab ini turun ke bawah
            ->orderByRaw("EXISTS (SELECT 1 FROM {$inputs} i WHERE i.customer_id = customers.id AND i.tab = ?) ASC", [$tab])
            ->orderBy($user->newQuery()
                ->select('fullname')
                ->whereColumn($user->getQualifiedKeyName(), $model->qualifyColumn('user_id'))
                ->limit(1))
            ->orderBy($model->getQualifiedKeyName())
            ->paginate(25)
            ->withQueryString();

        $sent = DB::table('zhpicture.crm_script_sends')
            ->whereIn('customer_id', $customers->getCollection()->modelKeys())
            ->get()
            ->mapWithKeys(fn ($s) => ["{$s->customer_id}-{$s->crm_script_id}" => true]);

        $history = DB::table('zhpicture.crm_task_inputs')
            ->whereIn('customer_id', $customers->getCollection()->modelKeys())
            ->where('tab', $tab)
            ->orderByDesc('id')
            ->get()
            ->groupBy('customer_id')
            ->map(fn ($rows) => $rows->map(fn ($row) => $this->historyLine($row))->all());

        $customers->through(function (Customer $customer) use ($scripts, $phoneColumn, $fallback, $history) {
            $name     = (string) ($customer->display_name ?: $customer->shipping_name);
            $column   = config('crm.user_nickname');
            $nickname = $column ? $customer->user?->{$column} : null;
            $rawPhone = ($phoneColumn ? $customer->user?->{$phoneColumn} : null) ?: $customer->{$fallback};
            $phone    = WhatsApp::phone($rawPhone);

            $messages = [];
            foreach ($scripts as $script) {
                $text = WhatsApp::render($script->body, $name, $nickname, config('crm.default_sapaan'));
                $messages[$script->id] = [
                    'text' => $text,
                    'link' => $phone ? WhatsApp::link($phone, $text) : null,
                ];
            }

            return (object) [
                'id' => $customer->id,
                'name' => $name,
                'phone' => $rawPhone,
                'level' => $customer->readable_loyalty_level,
                'last_transaction' => $customer->last_transaction
                    ? \Illuminate\Support\Carbon::parse($customer->last_transaction)->format('d/m/Y')
                    : '-',
                'last_contact' => $customer->last_contact
                    ? \Illuminate\Support\Carbon::parse($customer->last_contact)->format('d/m/Y H:i')
                    : '-',
                'history' => $history->get($customer->id, []),
                'messages' => $messages,
            ];
        });

        return view('crm.tasks', compact('customers', 'scripts', 'sent', 'q', 'journey', 'tab', 'counts', 'days', 'day', 'stages', 'showLast'))->with('kanals', self::KANAL);
    }

    public function input(Request $request, string $customer)
    {
        $journey = config('crm.journey');
        $data = $request->validate([
            'tab'     => ['required', 'string', 'in:' . implode(',', array_keys($journey))],
            'kanal'   => ['required', 'string', 'in:' . implode(',', array_keys(self::KANAL))],
            'catatan' => ['required', 'string', 'max:1000'],
            'jadwal'  => ['nullable', 'date'],
        ]);
        abort_unless(Customer::whereKey($customer)->exists(), 404);

        $staff = auth()->id();
        $staff = \Illuminate\Support\Str::isUuid((string) $staff) ? $staff : null;

        DB::transaction(function () use ($data, $customer, $staff, $journey) {
            DB::table('zhpicture.crm_task_inputs')->insert([
                'customer_id' => $customer, 'tab' => $data['tab'], 'kanal' => $data['kanal'],
                'catatan' => $data['catatan'], 'jadwal_berikutnya' => $data['jadwal'] ?? null,
                'staff_id' => $staff, 'created_at' => now(),
            ]);

            // Catat juga sebagai follow-up supaya Last Contact di menu Customer ikut berubah
            DB::table('zhpicture.crm_followups')->insert([
                'customer_id' => $customer, 'staff_id' => $staff, 'kanal' => $data['kanal'],
                'catatan' => '[' . $journey[$data['tab']]['label'] . '] ' . $data['catatan'],
                'jadwal_berikutnya' => $data['jadwal'] ?? null,
                'status' => config('crm.followup.status', 'selesai'),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        $lastContact = Customer::query()->whereKey($customer)
            ->selectRaw(Customer::lastContactSql() . ' AS lc')->value('lc');

        $history = DB::table('zhpicture.crm_task_inputs')->where('customer_id', $customer)->where('tab', $data['tab'])
            ->orderByDesc('id')->get()->map(fn ($row) => $this->historyLine($row))->all();

        return response()->json([
            'last_contact' => \Illuminate\Support\Carbon::parse($lastContact)->format('d/m/Y H:i'),
            'history' => $history,
        ]);
    }

    public function status(Request $request, CrmScript $script, string $customer)
    {
        $request->validate(['sent' => ['required', 'boolean']]);
        abort_unless(Customer::whereKey($customer)->exists(), 404);

        $key = ['crm_script_id' => $script->id, 'customer_id' => $customer];

        DB::transaction(function () use ($request, $key, $script, $customer) {
            $already = DB::table('zhpicture.crm_script_sends')->where($key)->exists();

            if ($request->boolean('sent')) {
                DB::table('zhpicture.crm_script_sends')->updateOrInsert($key, ['sent_at' => now()]);

                // Catat sebagai follow-up supaya Last Contact di menu Customer ikut berubah
                if (! $already) {
                    $staff = auth()->id();
                    DB::table('zhpicture.crm_followups')->insert([
                        'customer_id' => $customer,
                        'staff_id'    => \Illuminate\Support\Str::isUuid((string) $staff) ? $staff : null,
                        'kanal'       => config('crm.followup.kanal', 'whatsapp'),
                        'catatan'     => 'Kirim WA: ' . $script->title,
                        'status'      => config('crm.followup.status', 'selesai'),
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            } else {
                DB::table('zhpicture.crm_script_sends')->where($key)->delete();
            }
        });

        return response()->noContent();
    }
}
