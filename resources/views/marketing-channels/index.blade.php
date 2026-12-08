@extends('tablar::page')

@section('content')
    <style>
        .ch-card { border: 1px solid #eef0f4; border-radius: 14px; box-shadow: 0 1px 2px rgba(16,24,40,.04); }

        /* Baris channel: grid di desktop, menumpuk rapi di tablet/mobile */
        .ch-head, .ch-row {
            display: grid;
            grid-template-columns: 84px minmax(180px, 1fr) 150px 110px 80px 170px;
            gap: 12px; align-items: center; padding: 12px 16px;
        }
        .ch-head { background: #f9fafb; border-bottom: 1px solid #eaecf0; font-size: .72rem; font-weight: 600; color: #667085; border-radius: 14px 14px 0 0; }
        .ch-row { border-bottom: 1px solid #f2f4f7; }
        .ch-row:last-child { border-bottom: 0; }
        .ch-row:hover { background: #fafbff; }
        .ch-row .ch-label { display: none; font-size: .7rem; color: #98a2b3; margin-bottom: 2px; }
        .ch-code { font-size: .75rem; color: #98a2b3; }
        .ch-actions { display: flex; justify-content: flex-end; gap: 6px; }
        .ch-pill { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: .75rem; font-weight: 600; background: #f2f4f7; color: #475467; }

        /* Tablet */
        @media (max-width: 991.98px) {
            .ch-head { display: none; }
            .ch-row { grid-template-columns: 84px 1fr 1fr; grid-template-areas: "urut nama nama" "kode cust aktif" "aksi aksi aksi"; }
            .ch-row .c-urut { grid-area: urut; } .ch-row .c-nama { grid-area: nama; }
            .ch-row .c-kode { grid-area: kode; } .ch-row .c-cust { grid-area: cust; }
            .ch-row .c-aktif { grid-area: aktif; } .ch-row .c-aksi { grid-area: aksi; }
            .ch-row .ch-label { display: block; }
            .ch-row .c-aksi .ch-actions { justify-content: flex-end; }
        }
        /* Mobile */
        @media (max-width: 575.98px) {
            .ch-row { grid-template-columns: 1fr 1fr; grid-template-areas: "nama nama" "urut aktif" "kode cust" "aksi aksi"; padding: 14px; }
            .ch-row .c-aksi .btn-save { flex: 1; }
        }
        .ch-add { display: flex; gap: 8px; }
        @media (max-width: 575.98px) { .ch-add { flex-direction: column; } .ch-add .btn { width: 100%; } }
    </style>

    <!-- Page header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2>Channel Pemasaran</h2>
                    <div class="text-secondary small">Pilihan dropdown channel di form customer dan kartu di halaman Customers.</div>
                </div>
                <div class="col-12 col-md-auto ms-auto d-print-none">
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Kembali ke Customers
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <a href="#" class="btn-close" data-bs-dismiss="alert"></a>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            {{-- Tambah channel --}}
            <div class="card ch-card mb-3">
                <div class="card-body">
                    <form method="POST" action="{{ route('marketing-channels.store') }}" class="ch-add">
                        @csrf
                        <input type="text" name="name" class="form-control" placeholder="Nama channel baru, mis. Shopee" value="{{ old('name') }}" maxlength="60" required>
                        <button class="btn btn-warning text-nowrap" data-bs-toggle="tooltip" title="Tambah"><i class="ti ti-plus me-1"></i></button>
                    </form>
                </div>
            </div>

            {{-- Daftar channel --}}
            <div class="card ch-card">
                <div class="ch-head">
                    <div>No.</div><div>Nama</div><div>Kode</div><div>Customer</div><div>Aktif</div><div class="text-end">Aksi</div>
                </div>

                @forelse ($channels as $c)
                    @php $count = (int) ($used[$c->code] ?? 0); @endphp
                    <form method="POST" action="{{ route('marketing-channels.update', $c) }}" class="ch-row">
                        @csrf @method('PUT')

                        <div class="c-urut">
                            <div class="ch-label">No.</div>
                            <input type="number" name="sort_order" value="{{ $c->sort_order }}" class="form-control form-control-sm" min="0">
                        </div>
                        <div class="c-nama">
                            <div class="ch-label">Nama</div>
                            <input type="text" name="name" value="{{ $c->name }}" class="form-control form-control-sm" maxlength="60" required>
                        </div>
                        <div class="c-kode">
                            <div class="ch-label">Kode</div>
                            <span class="ch-code">{{ $c->code }}</span>
                        </div>
                        <div class="c-cust">
                            <div class="ch-label">Customer</div>
                            <span class="ch-pill">{{ number_format($count) }}</span>
                        </div>
                        <div class="c-aktif">
                            <div class="ch-label">Aktif</div>
                            <label class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($c->is_active)>
                            </label>
                        </div>
                        <div class="c-aksi">
                            <div class="ch-actions">
                                <button type="submit"
                                        class="btn btn-icon btn-sm btn-warning btn-save"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Simpan">
                                    <i class="ti ti-device-floppy"></i>
                                </button>

                                @if ($count === 0)
                                    <button type="submit"
                                            form="del-{{ $c->id }}"
                                            class="btn btn-icon btn-sm btn-ghost-danger"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Hapus">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                    @if ($count === 0)
                        <form id="del-{{ $c->id }}" method="POST" action="{{ route('marketing-channels.destroy', $c) }}"
                              onsubmit="return confirm('Hapus channel ini?')" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    @endif
                @empty
                    <div class="p-4 text-center text-secondary">Belum ada channel.</div>
                @endforelse
            </div>

        </div>
    </div>
@endsection