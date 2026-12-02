<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MarketingChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MarketingChannelController extends Controller
{
    // Tambahkan pengecekan permission sesuai ActiveRole yang kamu pakai, mis.
    // abort_unless(ActiveRole::hasPermission('ubah data customer'), 403);

    public function index()
    {
        $used = Customer::query()->whereNotNull('channel')->where('channel', '!=', '')
            ->selectRaw('channel, COUNT(*) AS total')->groupBy('channel')->pluck('total', 'channel');

        return view('marketing-channels.index', [
            'channels' => MarketingChannel::ordered()->get(),
            'used'     => $used,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:60']);
        $code = Str::slug($data['name'], '_');

        abort_if($code === '', 422, 'Nama channel tidak valid.');
        if (MarketingChannel::where('code', $code)->exists()) {
            return back()->withErrors(['name' => 'Channel tersebut sudah ada.'])->withInput();
        }

        MarketingChannel::create([
            'code' => $code, 'name' => $data['name'],
            'sort_order' => (int) MarketingChannel::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Channel ditambahkan.');
    }

    public function update(Request $request, MarketingChannel $marketingChannel)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:60',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // code tidak diubah supaya data customer tetap nyambung
        $marketingChannel->update([
            'name'       => $data['name'],
            'sort_order' => $data['sort_order'] ?? $marketingChannel->sort_order,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Channel diperbarui.');
    }

    public function destroy(MarketingChannel $marketingChannel)
    {
        if (Customer::where('channel', $marketingChannel->code)->exists()) {
            return back()->withErrors(['name' => 'Channel masih dipakai customer. Nonaktifkan saja.']);
        }

        $marketingChannel->delete();
        return back()->with('success', 'Channel dihapus.');
    }
}