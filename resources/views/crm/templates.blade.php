@extends(config('crm.layout'))

@section(config('crm.section'))
@include('crm.style')
<div class="crm-page">

<div class="crm">
    <h3>{{ $editing ? 'Edit Script' : 'Tambah Script' }}</h3>
    @if (session('success')) <p class="ok">{{ session('success') }}</p> @endif
    @foreach ($errors->all() as $error) <p class="err">{{ $error }}</p> @endforeach

    <form method="POST" action="{{ $editing ? route('crm.templates.update', $editing) : route('crm.templates.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <label>Tahapan (pilih atau ketik baru)
            <input type="text" name="stage" list="stages" required maxlength="50" value="{{ old('stage', $editing?->stage) }}">
        </label>
        <datalist id="stages">
            @foreach ($stages as $item) <option value="{{ $item }}"></option> @endforeach
        </datalist>
        <label>Mode
            <input type="number" name="mode" min="1" max="999" value="{{ old('mode', $editing?->mode) }}">
        </label>
        <label>Isi pesan. Variabel: <code>{sapaan}</code> <code>{nickname}</code> <code>{nama}</code> <code>[Nama]</code> <code>[Pagi/Siang/Sore]</code>
            <textarea name="body" rows="7" required maxlength="2000" placeholder="Assalamualaikum, {sapaan} {nickname}.">{{ old('body', $editing?->body) }}</textarea>
        </label>
        <button class="btn">Simpan</button>
        @if ($editing) <a href="{{ route('crm.templates.index') }}">Batal</a> @endif
    </form>
</div>

<div class="crm">
    <h3>Daftar Script</h3>
    <div class="scroll">
        <table>
            <tr class="head"><th style="width:160px">TAHAPAN</th><th style="width:80px">MODE</th><th>ISI PESAN</th></tr>
            @forelse ($scripts->flatten(1) as $script)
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
            @empty
                <tr><td colspan="3">Belum ada script.</td></tr>
            @endforelse
        </table>
    </div>
</div>
</div>
@endsection
