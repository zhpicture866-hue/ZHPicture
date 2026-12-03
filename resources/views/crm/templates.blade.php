@extends(config('crm.layout'))

@section(config('crm.section'))
@include('crm.style')
<div class="crm-page">

<div class="crm">
    <h3>{{ $editing ? 'Edit Script' : 'Tambah Script' }}</h3>
    @if (session('success')) <p class="ok">{{ session('success') }}</p> @endif
    @foreach ($errors->all() as $error) <p class="err">{{ $error }}</p> @endforeach

    <form class="crm-form" method="POST"
          action="{{ $editing ? route('crm.templates.update', $editing) : route('crm.templates.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="cf-grid">
            <div class="cf-field">
                <label for="loyalty_level">Kategori Loyalty Level</label>
                <select name="loyalty_level" id="loyalty_level" required>
                    <option value="" disabled {{ old('loyalty_level', $editing?->loyalty_level) ? '' : 'selected' }}>Pilih kategori</option>
                    @foreach ($levels as $lv)
                        <option value="{{ $lv }}" @selected(old('loyalty_level', $editing?->loyalty_level) === $lv)>{{ $lv }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cf-field">
                <label for="stage">Tahapan <small>(pilih atau ketik baru)</small></label>
                <input type="text" name="stage" id="stage" list="stages" required maxlength="50"
                       placeholder="Contoh: FAQ HARGA" autocomplete="off"
                       value="{{ old('stage', $editing?->stage) }}">
                <datalist id="stages">
                    @foreach ($stages as $item) <option value="{{ $item }}"></option> @endforeach
                </datalist>
            </div>

            <div class="cf-field">
                <label for="mode">Mode</label>
                <input type="number" name="mode" id="mode" min="1" max="999" placeholder="1"
                       value="{{ old('mode', $editing?->mode) }}">
            </div>
        </div>

        <div class="cf-field">
            <label for="body">Isi pesan</label>
            <div class="cf-vars">
                <span>Variabel:</span>
                <code>{sapaan}</code> <code>{nickname}</code> <code>{nama}</code> <code>[Nama]</code> <code>[Pagi/Siang/Sore]</code>
            </div>
            <textarea name="body" id="body" rows="7" required maxlength="2000"
                      placeholder="Assalamualaikum, {sapaan} {nickname}.">{{ old('body', $editing?->body) }}</textarea>
        </div>

        <div class="cf-actions">
            <button type="submit" class="btn">Simpan</button>
            @if ($editing) <a class="cf-cancel" href="{{ route('crm.templates.index') }}">Batal</a> @endif
        </div>
    </form>
</div>

<div class="crm">
    <h3>Daftar Script</h3>

    @forelse ($scripts as $level => $items)
        <details class="lv-group" {{ $loop->first ? 'open' : '' }}>
            <summary>{{ $level }} <span class="lv-count">{{ $items->count() }}</span></summary>
            <div class="scroll">
                <table>
                    <tr class="head"><th style="width:160px">TAHAPAN</th><th style="width:80px">MODE</th><th>ISI PESAN</th></tr>
                    @foreach ($items as $script)
                        <tr>
                            <td>{{ $script->stage }}</td>
                            <td>{{ $script->mode }}</td>
                            <td>
                                <div style="white-space:pre-line">{{ $script->body }}</div>
                                <a href="{{ route('crm.templates.index', ['edit' => $script->id]) }}">Edit</a>
                                <form method="POST" action="{{ route('crm.templates.destroy', $script) }}" style="display:inline !important"
                                      onsubmit="return confirm('Hapus script ini beserta status kirimnya?')">
                                    @csrf @method('DELETE')
                                    <button class="link err">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </details>
    @empty
        <p>Belum ada script.</p>
    @endforelse
</div>
</div>
<script>
(() => {
    const byLevel = @json($stagesByLevel);
    const all = @json($stages);
    const sel = document.getElementById('loyalty_level');
    const list = document.getElementById('stages');
    const render = () => {
        const items = (byLevel[sel.value] && byLevel[sel.value].length) ? byLevel[sel.value] : all;
        list.innerHTML = items.map(s => `<option value="${s}"></option>`).join('');
    };
    sel.addEventListener('change', render);
    render();
})();
</script>
@endsection