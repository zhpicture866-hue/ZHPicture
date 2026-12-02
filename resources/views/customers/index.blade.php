@extends('tablar::page')

@section('content')
    @php
        $cards = [
            1 => ['label' => 'Total Leads',  'icon' => 'ti-user-search'],
            2 => ['label' => 'Prospek',      'icon' => 'ti-target-arrow'],
            3 => ['label' => 'New Customer', 'icon' => 'ti-user-plus'],
            4 => ['label' => 'Silver',       'icon' => 'ti-medal'],
            5 => ['label' => 'Gold',         'icon' => 'ti-trophy'],
            6 => ['label' => 'Platinum',     'icon' => 'ti-diamond'],
        ];
        $grand = $filteredTotal;
    @endphp

    <style>
        /* ---------- Stat cards ---------- */
        .stat-card { border: 1px solid #eef0f4; border-radius: 14px; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
        .stat-card .stat-label { font-size: .8rem; color: #667085; }
        .stat-card .stat-value { font-size: 1.7rem; font-weight: 700; line-height: 1.2; color: #101828; }
        .stat-card .stat-sub   { font-size: .72rem; color: #98a2b3; }
        .stat-icon { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; }

        /* ---------- Warna per level ---------- */
        .lv-1 { --c: #667085; --bg: #f2f4f7; }
        .lv-2 { --c: #b54708; --bg: #fffaeb; }
        .lv-3 { --c: #175cd3; --bg: #eff8ff; }
        .lv-4 { --c: #475467; --bg: #eaecf0; }
        .lv-5 { --c: #b78103; --bg: #fef7c3; }
        .lv-6 { --c: #6941c6; --bg: #f4ebff; }
        .stat-icon.lv-1, .stat-icon.lv-2, .stat-icon.lv-3,
        .stat-icon.lv-4, .stat-icon.lv-5, .stat-icon.lv-6 { color: var(--c); background: var(--bg); }
        .lv-badge { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: .75rem; font-weight: 600; color: var(--c); background: var(--bg); }

        /* ---------- Tabs filter ---------- */
        /* Kartu Total Customer (highlight) */
        .stat-total { background: #101828; border-color: #101828; }
        .stat-total .stat-label, .stat-total .stat-sub { color: #d0d5dd; }
        .stat-total .stat-value { color: #fff; }
        .stat-total .stat-icon { background: rgba(255,255,255,.14); color: #fff; }

        /* Tab bisa digeser (swipe) horizontal di mobile */
        .filter-tabs {
            display: flex; flex-wrap: nowrap; gap: 2px;
            width: fit-content; max-width: 100%;
            overflow-x: auto; -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity; scrollbar-width: none;
            background: #f2f4f7; padding: 4px; border-radius: 10px;
        }
        .filter-tabs::-webkit-scrollbar { display: none; }
        .filter-tabs .tab-btn { white-space: nowrap; flex-shrink: 0; scroll-snap-align: center; }
        @media (max-width: 575.98px) { .filter-tabs { width: 100%; } }
        .filter-tabs .tab-btn { border: 0; background: transparent; padding: 6px 14px; border-radius: 8px; font-size: .8rem; font-weight: 500; color: #667085; cursor: pointer; }
        .filter-tabs .tab-btn.active { background: #fff; color: #101828; box-shadow: 0 1px 2px rgba(16,24,40,.1); }

        /* ---------- Tabel ---------- */
        #tableCustomers thead th { background: #f9fafb; font-size: .72rem; text-transform: none; letter-spacing: 0; color: #667085; font-weight: 600; border-bottom: 1px solid #eaecf0; }
        #tableCustomers tbody td { padding-top: 14px; padding-bottom: 14px; border-bottom: 1px solid #f2f4f7; }
        #tableCustomers tbody tr:hover { background: #fafbff; }
        .cust-avatar { width: 38px; height: 38px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: .78rem; font-weight: 700; flex-shrink: 0; }
        .cust-avatar.av-0 { background: #e0eaff; color: #3538cd; }
        .cust-avatar.av-1 { background: #d1fadf; color: #027a48; }
        .cust-avatar.av-2 { background: #fef0c7; color: #b54708; }
        .cust-avatar.av-3 { background: #ffe4e8; color: #c01048; }
        .cust-avatar.av-4 { background: #f4ebff; color: #6941c6; }
        .cust-avatar-img { object-fit: cover; background: #f2f4f7; }
        .cust-name  { font-weight: 600; color: #101828; text-decoration: none; }
        .cust-name:hover { color: #4f46e5; }
        .cust-email { font-size: .75rem; color: #98a2b3; }

        /* ---------- Channel Pemasaran ---------- */
        .channel-scroller { position: relative; }
        .channel-wrap { display: flex; gap: 10px; overflow-x: auto; padding: 2px 2px 4px; scrollbar-width: none; scroll-behavior: smooth; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch; cursor: grab; }
        .channel-wrap.dragging { cursor: grabbing; scroll-behavior: auto; user-select: none; }
        .channel-wrap.dragging .channel-item { pointer-events: none; }
        .ch-arrow { position: absolute; top: 50%; transform: translateY(-50%); z-index: 2; width: 32px; height: 32px; border-radius: 50%; border: 1px solid #e4e7ec; background: #fff; box-shadow: 0 2px 6px rgba(16,24,40,.12); display: none; align-items: center; justify-content: center; color: #344054; padding: 0; }
        .ch-arrow:hover { background: #f9fafb; }
        .ch-arrow.show { display: inline-flex; }
        .ch-prev { left: -10px; } .ch-next { right: -10px; }
        .channel-wrap::-webkit-scrollbar { display: none; }
        .channel-item { flex: 0 0 auto; min-width: 150px; display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1px solid #eef0f4; border-radius: 12px; background: #fff; cursor: pointer; text-align: left; transition: .15s; }
        .channel-item:hover { border-color: #c7d2fe; background: #fafbff; }
        .channel-item.active { border-color: #4f46e5; background: #eef2ff; }
        .channel-item .ch-icon { width: 34px; height: 34px; border-radius: 10px; background: #f2f4f7; color: #475467; display: inline-flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .channel-item.active .ch-icon { background: #4f46e5; color: #fff; }
        .channel-item .ch-name { font-size: .78rem; color: #667085; line-height: 1.2; }
        .channel-item .ch-count { font-size: 1.15rem; font-weight: 700; color: #101828; line-height: 1.2; }
        .channel-item .ch-pct { font-size: .68rem; color: #98a2b3; }

        /* DataTables */
        .dt-container .dt-search input { border-radius: 999px; padding-left: 14px; min-width: 240px; }
        .dt-container .dt-paging .dt-paging-button.current { background: #4f46e5 !important; color: #fff !important; border-color: #4f46e5 !important; border-radius: 8px; }
    </style>

    <!-- Page header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2>Customers</h2>
                    <div class="text-secondary small">Semua data pelanggan dalam satu tempat.</div>
                </div>
                <div class="col-12 col-md-auto ms-auto d-print-none">
                    @can('tambah data customer')
                        <a href="{{ route('customers.create') }}" class="btn btn-dark">
                            <i class="ti ti-plus me-1"></i> Tambah Data Customer
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">

            @if($canViewAll)
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <div class="filter-tabs" id="rangeTabs">
                    <button type="button" class="tab-btn active" data-range="">Semua</button>
                    <button type="button" class="tab-btn" data-range="today">Hari Ini</button>
                    <button type="button" class="tab-btn" data-range="7d">7 Hari</button>
                    <button type="button" class="tab-btn" data-range="month">Bulan Ini</button>
                    <button type="button" class="tab-btn" data-range="last_month">Bulan Lalu</button>
                    <button type="button" class="tab-btn" data-range="3m">3 Bulan</button>
                    <button type="button" class="tab-btn" data-range="year">Tahun Ini</button>
                </div>
                <div class="d-flex align-items-center gap-2 ms-md-auto">
                    <input type="date" id="rangeStart" class="form-control form-control-sm" style="width:auto">
                    <span class="text-secondary">–</span>
                    <input type="date" id="rangeEnd" class="form-control form-control-sm" style="width:auto">
                </div>
            </div>
            <div class="row g-3 mb-3">
                {{-- Total seluruh customer --}}
                <div class="col-12 col-xl">
                    <div class="card stat-card stat-total">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="stat-label">Total Customer</div>
                                <span class="stat-icon"><i class="ti ti-users"></i></span>
                            </div>
                            <div class="stat-value mt-1" data-stat="total">{{ number_format($total) }}</div>
                            <div class="stat-sub">Seluruh level</div>
                        </div>
                    </div>
                </div>

                @foreach ($cards as $level => $c)
                    <div class="col-6 col-md-4 col-xl">
                        <div class="card stat-card">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="stat-label">{{ $c['label'] }}</div>
                                    <span class="stat-icon lv-{{ $level }}"><i class="ti {{ $c['icon'] }}"></i></span>
                                </div>
                                <div class="stat-value mt-1" data-stat="{{ $level }}">{{ number_format($stats[$level]) }}</div>
                                <div class="stat-sub" data-stat-pct="{{ $level }}">
                                    {{ $grand > 0 ? round($stats[$level] / $grand * 100) : 0 }}% dari total
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
            {{-- ===== Tabel ===== --}}
            <div class="card stat-card">
                <div class="card-body">
                    @if($canViewAll)
                    {{-- ===== Channel Pemasaran ===== --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="fw-semibold">Channel Pemasaran</div>
                            <div class="d-flex align-items-center gap-3">
                                <a href="#" id="resetChannel" class="small text-secondary d-none">Reset filter</a>
                                @if(!empty($canManageChannel))
                                    <a href="{{ route('marketing-channels.index') }}" class="small text-secondary"><i class="ti ti-settings"></i> Atur channel</a>
                                @endif
                            </div>
                        </div>
                        <div class="channel-scroller">
                        <button type="button" class="ch-arrow ch-prev" aria-label="Geser ke kiri"><i class="ti ti-chevron-left"></i></button>
                        <div class="channel-wrap" id="channelCards">
                            @php
                                $channelIcons = [
                                    'instagram' => 'ti-brand-instagram', 'whatsapp' => 'ti-brand-whatsapp',
                                    'tiktok' => 'ti-brand-tiktok', 'facebook' => 'ti-brand-facebook',
                                    'google' => 'ti-brand-google', 'website' => 'ti-world',
                                    'referral' => 'ti-users-group', 'offline' => 'ti-building-store',
                                ];
                                $channelStats = $channelStats ?? [];
                                $channelTotal = collect($channelStats)->sum('count');
                            @endphp
                            @forelse ($channelStats as $key => $ch)
                                <button type="button" class="channel-item" data-channel="{{ $key }}">
                                    <span class="ch-icon"><i class="ti {{ $channelIcons[strtolower($key)] ?? 'ti-speakerphone' }}"></i></span>
                                    <span>
                                        <span class="ch-name d-block">{{ $ch['label'] }}</span>
                                        <span class="ch-count" data-ch-count="{{ $key }}">{{ number_format($ch['count']) }}</span>
                                        <span class="ch-pct" data-ch-pct="{{ $key }}">{{ $channelTotal > 0 ? round($ch['count'] / $channelTotal * 100) : 0 }}%</span>
                                    </span>
                                </button>
                            @empty
                                <div class="text-secondary small">Belum ada data channel.</div>
                            @endforelse
                        </div>
                        <button type="button" class="ch-arrow ch-next" aria-label="Geser ke kanan"><i class="ti ti-chevron-right"></i></button>
                        </div>
                    </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        @if($canViewAll)
                        <div class="filter-tabs" id="loyaltyTabs">
                            <button type="button" class="tab-btn active" data-level="">Semua</button>
                            @foreach ($cards as $level => $c)
                                <button type="button" class="tab-btn" data-level="{{ $level }}">
                                    {{ $level === 1 ? 'Lead' : $c['label'] }}
                                </button>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table id="tableCustomers" class="table table-vcenter text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Customer</th>
                                    {{-- <th>ID Customer</th> --}}
                                    <th>Channel</th>
                                    <th>Kategori</th>
                                    <th>Order</th>
                                    <th>Last Contact</th>
                                    <th>Loyalty</th>
                                    <th width="15%" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('tambah data customer')
        <a href="{{ route('customers.create') }}" class="mobile-fab d-md-none">
            <i class="ti ti-plus" style="font-size:26px"></i>
        </a>
    @endcan
@endsection

@push('js')
    <script>
        $(function () {
            let activeLevel = '', activeChannel = '';
            let activeRange = '', rangeStart = '', rangeEnd = '';

            const table = $('#tableCustomers').DataTable({
                scrollX: true,
                serverSide: true,
                processing: true,
                responsive: false,
                ajax: {
                    url: '{{ route('customers.index') }}',
                    data: function (d) {
                        d.loyalty = activeLevel;
                        d.channel = activeChannel;
                        d.range   = activeRange;
                        d.date_start   = rangeStart;
                        d.date_end     = rangeEnd;
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'customer', name: 'customer', orderable: false },
                    // { data: 'nic', name: 'nic' },
                    { data: 'channel', name: 'channel' },
                    { data: 'category', name: 'category' },
                    { data: 'orders', name: 'orders', searchable: false },
                    { data: 'last_contact', name: 'last_contact', orderable: false, searchable: false },
                    { data: 'loyalty', name: 'loyalty', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' },
                ],
                language: {
                    search: "",
                    searchPlaceholder: "Cari pelanggan...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: { first: "Awal", last: "Akhir", next: "›", previous: "‹" }
                },
                initComplete: function () {
                    $('.dt-search input').removeClass('form-control-sm').addClass('form-control');
                }
            });

            // Tab filter
            $('#loyaltyTabs').on('click', '.tab-btn', function () {
                $('#loyaltyTabs .tab-btn').removeClass('active');
                $(this).addClass('active');
                this.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                activeLevel = $(this).data('level');
                table.ajax.reload();
            });
            // ===== Geser kartu channel: tombol panah, drag mouse, swipe sentuh, Shift+scroll =====
            (function () {
                const wrap = document.getElementById('channelCards');
                if (!wrap) return;
                const prev = document.querySelector('.ch-prev'), next = document.querySelector('.ch-next');

                const updateArrows = () => {
                    const max = wrap.scrollWidth - wrap.clientWidth;
                    prev.classList.toggle('show', wrap.scrollLeft > 4);
                    next.classList.toggle('show', wrap.scrollLeft < max - 4);
                };
                prev.addEventListener('click', () => wrap.scrollBy({ left: -wrap.clientWidth * 0.8 }));
                next.addEventListener('click', () => wrap.scrollBy({ left:  wrap.clientWidth * 0.8 }));
                wrap.addEventListener('scroll', updateArrows, { passive: true });
                window.addEventListener('resize', updateArrows);
                updateArrows();
                setTimeout(updateArrows, 300);

                // Drag dengan mouse (sentuhan sudah otomatis bisa di-swipe)
                let down = false, moved = false, startX = 0, startLeft = 0;
                wrap.addEventListener('pointerdown', e => {
                    if (e.pointerType !== 'mouse' || e.button !== 0) return;
                    down = true; moved = false; startX = e.clientX; startLeft = wrap.scrollLeft;
                });
                window.addEventListener('pointermove', e => {
                    if (!down) return;
                    const dx = e.clientX - startX;
                    if (!moved && Math.abs(dx) > 5) { moved = true; wrap.classList.add('dragging'); }
                    if (moved) wrap.scrollLeft = startLeft - dx;
                });
                window.addEventListener('pointerup', () => {
                    if (!down) return;
                    down = false;
                    if (moved) setTimeout(() => wrap.classList.remove('dragging'), 0);
                });
            })();

            // Filter Channel Pemasaran (klik lagi untuk batal)
            $('#channelCards').on('click', '.channel-item', function () {
                const ch = $(this).data('channel');
                const same = activeChannel === ch;
                $('#channelCards .channel-item').removeClass('active');
                activeChannel = same ? '' : ch;
                if (!same) $(this).addClass('active');
                if (!same) this.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
                $('#resetChannel').toggleClass('d-none', !activeChannel);
                table.ajax.reload();
            });
            $('#resetChannel').on('click', function (e) {
                e.preventDefault();
                activeChannel = '';
                $('#channelCards .channel-item').removeClass('active');
                $(this).addClass('d-none');
                table.ajax.reload();
            });

            $('#rangeTabs').on('click', '.tab-btn', function () {
                $('#rangeTabs .tab-btn').removeClass('active');
                $(this).addClass('active');
                activeRange = $(this).data('range');
                rangeStart = rangeEnd = '';
                $('#rangeStart, #rangeEnd').val('');
                table.ajax.reload();
            });

            // Filter rentang waktu (tanggal manual)
            $('#rangeStart, #rangeEnd').on('change', function () {
                rangeStart = $('#rangeStart').val();
                rangeEnd   = $('#rangeEnd').val();
                if (!rangeStart && !rangeEnd) return;
                if (rangeStart && rangeEnd && rangeEnd < rangeStart) return;   // hindari error validasi 422
                activeRange = 'custom';
                $('#rangeTabs .tab-btn').removeClass('active');
                table.ajax.reload();
            });
            // Update kartu setelah data di-reload (misal habis hapus)
            table.on('xhr.dt', function (e, settings, json) {
                if (json && json.channel_stats) {
                    const sum = Object.values(json.channel_stats).reduce((a, c) => a + c.count, 0);
                    Object.entries(json.channel_stats).forEach(([key, c]) => {
                        $('[data-ch-count="' + key + '"]').text(c.count.toLocaleString('id-ID'));
                        $('[data-ch-pct="' + key + '"]').text((sum ? Math.round(c.count / sum * 100) : 0) + '%');
                    });
                }
                if (!json || !json.stats) return;
                $('[data-stat="total"]').text(json.total.toLocaleString('id-ID'));

                const base = json.filtered_total;
                Object.entries(json.stats).forEach(([lvl, n]) => {
                    $('[data-stat="' + lvl + '"]').text(n.toLocaleString('id-ID'));
                    $('[data-stat-pct="' + lvl + '"]').text((base ? Math.round(n / base * 100) : 0) + '% dari total');
                });
            });

            // Hapus customer
            $('#tableCustomers').on('click', '.delete-customer', function () {
                const customerId = $(this).data('id');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data akan hilang secara permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: `/customers/${customerId}`,
                        method: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data Pelanggan telah dihapus.', timer: 2000, showConfirmButton: false });
                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire('Gagal', response.message || 'Tidak bisa menghapus data.', 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'Terjadi kesalahan saat menghapus.', 'error');
                        }
                    });
                });
            });
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Sukses!', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false });
        </script>
    @endif
@endpush