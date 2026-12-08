@extends('tablar::page')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h1 class="text-center">
                        TRANSAKSI
                    </h1>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('journals.report') }}" method="GET">
                        <div class="row mb-3">
                            {{-- @if (auth()->user()->hasRole('Super-Admin') || auth()->user()->hasRole('Pemilik Lisensi') || auth()->user()->hasRole('Akuntan'))
                                <div class="col-md-3">
                                    <label for="license_id" class="form-label">Lisensi</label>
                                    <select name="license_id" id="license_id" class="form-select select2">
                                        <option value="">-- Semua Lisensi --</option>
                                        @foreach ($licenses as $license)
                                            <option value="{{ $license->id }}" {{ request('license_id') == $license->id ? 'selected' : '' }}>
                                                {{ $license->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif    --}}

                        <div class="col-md-3">
                                <label for="account_id" class="form-label">Akun</label>
                                <select name="account_id" id="account_id" class="form-select select2">
                                    <option value="">-- Semua Akun --</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                            [{{ $account->account_code }}] {{ $account->account_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="start_date" class="form-label">Dari Tanggal</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label for="end_date" class="form-label">Sampai Tanggal</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-dark text-white">Filter</button>
                            <a href="{{ route('journals.report') }}" class="btn btn-secondary text-white">Reset</a>
                            <a href="{{ route('kas.export.excel', request()->all()) }}" class="btn btn-dark text-white">
                                <i class="ti ti-file-export"></i> Export Excel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="kasTable" class="table card-table table-vcenter text-nowrap">
                            <thead class="text-center">
                                <tr>
                                    <th>NO</th>
                                    <th>TANGGAL</th>
                                    <th class="desc-column">DESKRIPSI</th>
                                    <th class="code-column">KODE AKUN</th>
                                    <th class="account-column">AKUN</th>
                                    <th class="user-column">USER</th>
                                    <th class="user-column">PIC</th>
                                    <th>DEBIT (pemasukan)</th>
                                    <th>KREDIT (pengeluaran)</th>
                                    <th>SALDO</th>
                                    <th>KETERANGAN</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td></td>
                                    <td class="text-end">TOTAL</td>
                                    <td></td><td></td><td></td><td></td><td></td>
                                    <td class="text-end"></td>
                                    <td class="text-end"></td>
                                    <td class="text-end"></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
        $('.select2').select2({
            width: '100%'
        });
        
        const initialLicenseId = $('#license_id').val();

        if (initialLicenseId) {
            $('#license_id').trigger('change');
        }

        $('#license_id').on('change', function () {
            const licenseId = $(this).val();
            $('#account_id').html('<option value="">Memuat...</option>').prop('disabled', true);

            if (licenseId) {
                $.get(`/get-accounts-by-license/${licenseId}`, function (data) {
                    let options = '<option value="">-- Semua Akun --</option>';
                    data.forEach(function (account) {
                        options += `<option value="${account.id}">[${account.account_code}] ${account.account_name}</option>`;
                    });
                    $('#account_id').html(options).prop('disabled', false);
                });
            } else {
                $('#account_id').html('<option value="">-- Semua Akun --</option>').prop('disabled', false);
            }
        });

        let isMobile = window.innerWidth < 576;
        let table = $('#kasTable').DataTable({
            scrollY: '500px',
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: !isMobile ? { left: 2 } : false,
            processing: true,
            serverSide: true,
            ordering: false, // saldo berjalan hanya bermakna jika urut tanggal
            responsive: false,
            ajax: {
                url: "{{ route('journals.report') }}",
                data: function (d) {
                    d.account_id = $('#account_id').val();
                    d.start_date = $('input[name=start_date]').val();
                    d.end_date   = $('input[name=end_date]').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', searchable: false, className: 'text-center' },
                { data: 'transaction_date', searchable: false },
                { data: 'description', className: 'desc-column' },
                { data: 'account_code', className: 'text-center' },
                { data: 'account_name', className: 'account-column' },
                { data: 'person_name', className: 'user-column' },
                { data: 'pic' },
                { data: 'debit', searchable: false, className: 'text-end' },
                { data: 'credit', searchable: false, className: 'text-end' },
                { data: 'saldo', searchable: false, className: 'text-end' },
                { data: 'keterangan' },
            ],
            language: {
                    search: "",
                    searchPlaceholder: "Cari transaksi...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
            },
        });

        table.on('xhr', function (e, settings, json) {
            if (!json) return;
            $(table.column(7).footer()).text(json.total_debit);
            $(table.column(8).footer()).text(json.total_kredit);
            $(table.column(9).footer()).text(json.total_saldo);
        });

    });

    </script>
@endpush