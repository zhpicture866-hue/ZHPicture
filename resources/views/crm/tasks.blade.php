@extends(config('crm.layout'))

@section(config('crm.section'))
@include('crm.style')
<style>
    .crm dialog{border:1px solid #d5d9e0;border-radius:14px;padding:22px;width:min(480px,92vw)}
    .crm dialog::backdrop{background:rgba(0,0,0,.45)}
    .crm dialog { max-height: 90vh; overflow-y: auto; }
    .crm dialog h3 { margin: 0 0 16px; font-size: 18px; }
    .crm dialog label { display: block; margin-bottom: 14px; font-size: 14px; font-weight: 600; }
    .crm dialog label select,
    .crm dialog label input,
    .crm dialog label textarea { display: block; width: 100%; box-sizing: border-box; margin-top: 6px; font-weight: 400; }

    .crm .mh { margin-top: 20px; padding-top: 16px; border-top: 1px solid #e3e6eb; }
    .crm .mh h4 { margin: 0 0 10px; font-size: 15px; }
    .crm .mh-list { list-style: none; margin: 0; padding: 0; max-height: 200px; overflow-y: auto; }
    .crm .mh-list li { padding: 8px 0; border-bottom: 1px dashed #e3e6eb; font-size: 13.5px; line-height: 1.45; }
    .crm .mh-list li:last-child { border-bottom: 0; }
    .crm .mh-empty { margin: 0; font-size: 14px; color: #9aa1ad; }
    .btn.wa {
        background-color: #25D366;
        color: #fff;
        border: none;
        padding: 10px 10px;
        font-size: 20px;
        line-height: 1;
        border-radius: 6px;
    }

    .btn.wa:hover {
        background-color: #128C7E;
        color: #fff;
    }
</style>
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
                    @if ($showLast)<th>Transaksi Terakhir</th>@endif
                    <th>Kontak terakhir</th>
                    <th>Mode</th>
                    <th>Pesan</th>
                    <th>Kirim</th>
                    <th>Aksi</th>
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
                    <td class="last-contact">{{ $customer->last_contact }}</td>
                    @if ($selected)
                        <td>
                            <select class="form-select mode" autocomplete="off" aria-label="Mode untuk {{ $customer->name }}">
                                @foreach ($scripts as $script)
                                    @php($done = $sent->has($customer->id . '-' . $script->id))
                                        <option value="{{ $script->id }}" @selected($script->is($selected))
                                                data-title="{{ $script->title }}"
                                                data-text="{{ $customer->messages[$script->id]['text'] }}"
                                                data-link="{{ $customer->messages[$script->id]['link'] }}"
                                                data-url="{{ route('crm.tasks.status', [$script->id, $customer->id]) }}"
                                                data-sent="{{ $done ? 1 : 0 }}">
                                            {{ $done ? '✓ ' : '' }}{{ $script->title }}
                                        </option>
                                @endforeach
                            </select>
                        </td>
                        <td><div class="msg">{{ $message['text'] }}</div></td>
                        <td>
                            @if ($message['link'])
                                <a class="btn wa"
                                href="{{ $message['link'] }}"
                                target="_blank"
                                rel="noopener"
                                title="Kirim WhatsApp">
                                    <i class="ti ti-brand-whatsapp"></i>
                                </a>
                            @else
                                <span class="err" title="Nomor tidak valid">
                                    <i class="ti ti-alert-circle"></i>
                                </span>
                            @endif
                        </td>
                    @else
                        <td colspan="3">-</td>
                    @endif
                    <td>
                        <button type="button" class="btn input-btn"
                                data-name="{{ $customer->name }}"
                                data-url="{{ route('crm.tasks.input', $customer->id) }}"
                                data-history='@json($customer->history)'>Input manual</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ 6 + ($showLast ? 1 : 0) }}">Tidak ada customer.</td></tr>
            @endforelse
        </table>
    </div>

    <p>
        @if ($customers->previousPageUrl()) <a class="btn" href="{{ $customers->previousPageUrl() }}">Sebelumnya</a> @endif
        Halaman {{ $customers->currentPage() }} dari {{ $customers->lastPage() }}
        @if ($customers->nextPageUrl()) <a class="btn" href="{{ $customers->nextPageUrl() }}">Berikutnya</a> @endif
    </p>

    <dialog id="input-dialog">
        <form id="input-form">
            <h3 id="input-title">Input manual</h3>
            <label>Kanal
                <select name="kanal" class="form-select">
                    @foreach ($kanals as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Catatan
                <textarea name="catatan" rows="4" required maxlength="1000" placeholder="Hasil kontak, mis. Customer menjawab dan ingin reservasi"></textarea>
            </label>
            <label>Jadwal berikutnya (opsional)
                <input type="date" name="jadwal">
            </label>
            <p class="err" id="input-error"></p>
            <button type="submit" class="btn" id="input-save">Simpan</button>
            <button type="button" class="btn del" id="input-cancel">Batal</button>
            <div class="mh">
                <h4>Riwayat Kontak</h4>
                <ul id="input-history" class="mh-list"></ul>
                <p id="input-history-empty" class="mh-empty">Belum ada riwayat.</p>
            </div>
        </form>
    </dialog>
</div>

<script>
var CSRF = '{{ csrf_token() }}';
var TAB = @json($tab);

document.querySelectorAll('.crm select.mode').forEach(function (select) {
    var row = select.closest('tr');
    var message = row.querySelector('.msg');
    var link = row.querySelector('a.wa');

    select.addEventListener('change', function () {
        var option = select.options[select.selectedIndex];
        message.textContent = option.dataset.text;
        if (link) link.href = option.dataset.link;
    });

    // Klik Kirim WA: catat otomatis sebagai terkirim
    if (link) link.addEventListener('click', function () {
        var option = select.options[select.selectedIndex];
        if (option.dataset.sent === '1') return;
        fetch(option.dataset.url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF},
            body: JSON.stringify({sent: true})
        }).then(function (r) {
            if (!r.ok) throw new Error();
            option.dataset.sent = '1';
            option.textContent = '✓ ' + option.dataset.title;
        }).catch(function () { alert('Status gagal disimpan.'); });
    });
});

// Input manual: modal, lalu baris turun ke bawah dan History terisi
var dialog = document.getElementById('input-dialog');
var form = document.getElementById('input-form');
var errorBox = document.getElementById('input-error');
var saveButton = document.getElementById('input-save');
var activeButton = null;
var historyList = document.getElementById('input-history');
var historyEmpty = document.getElementById('input-history-empty');

function renderHistory(lines) {
    historyList.replaceChildren();
    lines.forEach(function (line) {
        var li = document.createElement('li');
        li.textContent = line;
        historyList.appendChild(li);
    });
    historyEmpty.style.display = lines.length ? 'none' : 'block';
}

document.querySelectorAll('.crm button.input-btn').forEach(function (button) {
    button.addEventListener('click', function () {
        activeButton = button;
        form.reset();
        errorBox.textContent = '';
        document.getElementById('input-title').textContent = 'Input manual: ' + button.dataset.name;
        renderHistory(JSON.parse(button.dataset.history || '[]'));
        dialog.showModal();
    });
});

document.getElementById('input-cancel').addEventListener('click', function () { dialog.close(); });

form.addEventListener('submit', function (event) {
    event.preventDefault();
    saveButton.disabled = true;
    errorBox.textContent = '';

    fetch(activeButton.dataset.url, {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF},
        body: JSON.stringify({tab: TAB, kanal: form.kanal.value, catatan: form.catatan.value, jadwal: form.jadwal.value || null})
    }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (data) {
            if (!r.ok) throw new Error(data.message || 'Gagal menyimpan.');
            return data;
        });
    }).then(function (data) {
    var row = activeButton.closest('tr');
    row.querySelector('.last-contact').textContent = data.last_contact;
    activeButton.dataset.history = JSON.stringify(data.history);   // riwayat terbaru untuk pembukaan modal berikutnya
    row.parentNode.appendChild(row); // pindah ke baris paling bawah
    dialog.close();
}).catch(function (error) {
        errorBox.textContent = error.message;
    }).finally(function () {
        saveButton.disabled = false;
    });
});
</script>
</div>
@endsection
