<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\CrmScript;
use Illuminate\Http\Request;

class ScriptController extends Controller
{
public function index(Request $request)
{
    $grouped = CrmScript::orderBy('mode')->orderBy('id')->get()
        ->sortBy(fn ($s) => $this->rank($s->stage))
        ->values()
        ->groupBy(fn ($s) => $s->loyalty_level ?: 'Belum dikategorikan');

    // urutan grup: sesuai LEVELS, lalu yang belum dikategorikan di paling bawah
    $scripts = collect(CrmScript::LEVELS)->push('Belum dikategorikan')
        ->mapWithKeys(fn ($lv) => [$lv => $grouped->get($lv)])
        ->filter();

    return view('crm.templates', [
        'scripts' => $scripts,
        'levels' => CrmScript::LEVELS,
        'stages' => collect(CrmScript::STAGES)->merge(CrmScript::distinct()->pluck('stage'))->unique()->values(),
        'stagesByLevel' => CrmScript::select('loyalty_level', 'stage')->distinct()->get()
            ->groupBy('loyalty_level')
            ->map(fn ($g) => $g->pluck('stage')->values()),
        'editing' => $request->filled('edit') ? CrmScript::find($request->query('edit')) : null,
    ]);
}

    public function store(Request $request)
    {
        CrmScript::create($this->validated($request));

        return redirect()->route('crm.templates.index')->with('success', 'Script ditambahkan.');
    }

    public function update(Request $request, CrmScript $script)
    {
        $script->update($this->validated($request));

        return redirect()->route('crm.templates.index')->with('success', 'Script diperbarui.');
    }

    public function destroy(CrmScript $script)
    {
        $script->delete();

        return redirect()->route('crm.templates.index')->with('success', 'Script dihapus.');
    }

    private function rank(string $stage): int
    {
        $i = array_search($stage, CrmScript::STAGES, true);

        return $i === false ? count(CrmScript::STAGES) : $i;
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'loyalty_level' => ['required', \Illuminate\Validation\Rule::in(CrmScript::LEVELS)],
            'stage'    => ['required', 'string', 'max:50'],
            'mode'     => ['nullable', 'integer', 'min:1', 'max:999'],
            'body'     => ['required', 'string', 'max:2000'],
        ]);
        $data['stage'] = mb_strtoupper(trim($data['stage']));
        $data['title'] = $data['stage'] . (empty($data['mode']) ? '' : ' ' . $data['mode']);
        $data['is_active'] = true;

        return $data;
    }
}
