@extends(config('crm.layout'))

@section(config('crm.section'))
@include('crm.style')
<div class="crm-page">

<div class="crm">
    <h3>Program CRM</h3>

    <div class="tabs">
        @foreach ($journey as $key => $item)
            <a href="{{ route('crm.tasks.index', ['tahap' => $key]) }}" class="{{ $key === $tab ? 'on' : '' }}">
                {{ $item['label'] }} ({{ $counts[$key] }})
            </a>
        @endforeach
    </div>

    @if (! empty($journey[$tab]['follow_up']))
        <div class="tabs">
            @foreach ($days as $item)
                <a href="{{ route('crm.tasks.index', ['tahap' => $tab, 'h' => $item]) }}" class="{{ $item === $day ? 'on' : '' }}">H+{{ $item }}</a>
            @endforeach
        </div>
    @endif

    <form method="GET">
        <input type="hidden" name="tahap" value="{{ $tab }}">
        <input type="hidden" name="h" value="{{ $day }}">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / nomor, lalu Enter">
    </form>

    @if ($scripts->whereIn('stage', $stages)->isEmpty())
        <p>Belum ada script untuk tahap ini. Buat di <a href="{{ route('crm.templates.index') }}">Template</a>
           dengan Tahapan: {{ implode(', ', $stages) }}.</p>
    @endif

    <div class="scroll">
        <table>
            <tr>
                <th>Nama</th>
                {{-- <th>Nomor</th>
                <th>Level</th> --}}
                @if ($showLast)<th>Transaksi Terakhir</th>@endif
                <th>Kontak terakhir</th>
                <th>Mode</th>
                <th>Pesan</th>
                <th>Kirim</th>
                <th>Status</th>
                @if ($withNote)<th>Keterangan</th>@endif
            </tr>
            @forelse ($customers as $customer)
                @php
                    // Default: script pertama yang belum terkirim
                    $main = $scripts->whereIn('stage', $stages);
                    $selected = $main->first(fn ($s) => ! $sent->has($customer->id . '-' . $s->id))
                        ?? $main->first() ?? $scripts->first();
                    $message = $selected ? $customer->messages[$selected->id] : null;
                @endphp
                <tr>
                    <td>{{ $customer->name }}</td>
                    {{-- <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->level }}</td> --}}
                    @if ($showLast)<td>{{ $customer->last_transaction }}</td>@endif
                    <td>{{ $customer->last_contact }}</td>
                    @if ($selected)
                        <td>
                            <select class="form-select mode" autocomplete="off" aria-label="Mode untuk {{ $customer->name }}">
                                @foreach ($scripts as $script)
                                    @php($done = $sent->has($customer->id . '-' . $script->id))
                                    <option value="{{ $script->id }}" @selected($script->is($selected))
                                            data-text="{{ $customer->messages[$script->id]['text'] }}"
                                            data-link="{{ $customer->messages[$script->id]['link'] }}"
                                            data-url="{{ route('crm.tasks.status', [$script->id, $customer->id]) }}"
                                            data-sent="{{ $done ? 1 : 0 }}">
                                        {{ $script->title }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><div class="msg">{{ $message['text'] }}</div></td>
                        <td>
                            @if ($message['link'])
                                <a class="btn wa" href="{{ $message['link'] }}" target="_blank" rel="noopener">Kirim WA</a>
                            @else
                                <span class="err">Nomor tidak valid</span>
                            @endif
                        </td>
                        <td>
                            <input type="checkbox" class="status" autocomplete="off" aria-label="Status kirim"
                                   @checked($sent->has($customer->id . '-' . $selected->id))>
                        </td>
                    @else
                        <td colspan="4">-</td>
                    @endif
                    @if ($withNote)
                        <td>
                            @if ($moves || $customer->replied)
                                <label style="white-space:nowrap"><input type="checkbox" class="reply" autocomplete="off"
                                    data-url="{{ route('crm.tasks.reply', $customer->id) }}" @checked($customer->replied)>
                                    Sudah menjawab WA</label>
                            @else - @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ 6 + ($showLast ? 1 : 0) + ($withNote ? 1 : 0) }}">Tidak ada customer.</td></tr>
            @endforelse
        </table>
    </div>

    <p>
        @if ($customers->previousPageUrl()) <a class="btn" href="{{ $customers->previousPageUrl() }}">Sebelumnya</a> @endif
        Halaman {{ $customers->currentPage() }} dari {{ $customers->lastPage() }}
        @if ($customers->nextPageUrl()) <a class="btn" href="{{ $customers->nextPageUrl() }}">Berikutnya</a> @endif
    </p>
</div>

{{-- Status dicentang manual, setelah pesan benar-benar terkirim di WhatsApp --}}
<script>
document.querySelectorAll('.crm select.mode').forEach(function (select) {
    var row = select.closest('tr');
    var message = row.querySelector('.msg');
    var link = row.querySelector('a.wa');
    var box = row.querySelector('input.status');

    select.addEventListener('change', function () {
        var option = select.options[select.selectedIndex];
        message.textContent = option.dataset.text;
        if (link) link.href = option.dataset.link;
        box.checked = option.dataset.sent === '1';
    });
    if (link) link.addEventListener('click', function () {
        var option = select.options[select.selectedIndex];
        if (box.checked) return;
        fetch(option.dataset.url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({sent: true})
        }).then(function (r) {
            if (!r.ok) throw new Error();
            option.dataset.sent = '1';
            box.checked = true;
        }).catch(function () { alert('Status gagal disimpan.'); });
    });
    box.addEventListener('change', function () {
        var option = select.options[select.selectedIndex];
        var checked = box.checked;
        box.disabled = select.disabled = true;

        fetch(option.dataset.url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({sent: checked})
        }).then(function (r) {
            if (!r.ok) throw new Error();
            option.dataset.sent = checked ? '1' : '0';
        }).catch(function () {
            box.checked = !checked;
            alert('Status gagal disimpan.');
        }).finally(function () {
            box.disabled = select.disabled = false;
        });
    });
});
document.querySelectorAll('.crm input.reply').forEach(function (box) {
    box.addEventListener('change', function () {
        var checked = box.checked;
        box.disabled = true;
        fetch(box.dataset.url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({replied: checked})
        }).then(function (r) {
            if (!r.ok) throw new Error();
            box.closest('tr').remove();
        }).catch(function () {
            box.checked = !checked; box.disabled = false; alert('Gagal menyimpan.');
        });
    });
});
</script>
</div>
@endsection
