@extends('tablar::page')

@section('content')

@php
    // Format rupiah, angka negatif tampil sebagai -Rp 6.200.000
    $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.');
    $tone = fn ($n) => $n < 0 ? 'text-danger' : 'text-success';
@endphp

<style>
    /* ===== Kartu statistik ===== */
    .dash-stat {
        display: block;
        height: 100%;
        min-width: 0;
        padding: 1rem 1.25rem;
        border: 1px solid var(--tblr-border-color);
        border-radius: .75rem;
        background: var(--tblr-bg-surface);
        color: inherit;
        text-decoration: none;
    }
    a.dash-stat:hover { border-color: var(--tblr-primary); color: inherit; }
    .dash-stat-label { font-size: .8125rem; color: var(--tblr-secondary); }
    .dash-stat-value {
        margin-top: .25rem;
        font-size: clamp(1.1rem, 1rem + .8vw, 1.375rem);
        font-weight: 700;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    /* ===== Total kas & bank ===== */
    .dash-total {
        height: 100%;
        padding: 1.25rem 1.5rem;
        border-radius: .75rem;
        background: var(--tblr-primary-lt);
    }
    .dash-total-value {
        margin-top: .25rem;
        font-size: clamp(1.5rem, 1.2rem + 1.5vw, 1.875rem);
        font-weight: 700;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    /* ===== Saldo per akun ===== */
    .dash-account {
        display: flex;
        align-items: center;
        gap: .875rem;
        height: 100%;
        min-width: 0;
        padding: .875rem 1rem;
        border: 1px solid var(--tblr-border-color);
        border-radius: .75rem;
    }
    .dash-account-icon {
        flex: none;
        display: grid;
        place-items: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: .625rem;
        background: var(--tblr-bg-surface-secondary);
        font-size: 1.25rem;
    }
    .dash-account-info { min-width: 0; }
    .dash-account-name { font-size: .875rem; color: var(--tblr-secondary); overflow-wrap: anywhere; }
    .dash-account-balance { font-weight: 600; font-size: 1rem; overflow-wrap: anywhere; }

    /* ===== Judul ===== */
    .dash-card-title { margin: 0; font-size: 1.125rem; font-weight: 600; }
    .dash-section-title { margin: 1.5rem 0 .75rem; font-size: 1rem; font-weight: 600; }

    /* ===== Sapaan: judul di atas, keterangan di bawah ===== */
    .page-title {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
    }
    .page-title h2 { margin: 0; font-size: clamp(1.25rem, 1.1rem + .8vw, 1.5rem); }
    .page-title > div { display: block; width: 100%; font-size: .9375rem; }

    /* ===== Mobile ===== */
    @media (max-width: 575.98px) {
        .dash-stat { padding: .75rem .875rem; }
        .dash-total { padding: 1rem; }
        .dash-account { padding: .75rem; gap: .75rem; }
        .dash-account-icon { width: 2.25rem; height: 2.25rem; font-size: 1.125rem; }
        .dashboard-container { padding-left: 12px; padding-right: 12px; }
    }

    .footer.footer-transparent {
        display: flex;
        margin-left: 0;
        flex-direction: column;
        padding: 20px 20px 20px 16px;
        transition: all .3s ease;
    }
    .sidebar-collapsed .footer.footer-transparent {
        padding-left: 20px;
        padding-right: 18px;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
</style>

<div class="page-body">
    <div class="container-xl dashboard-container">
        <div class="page-title mb-4">
            <h2 class="mb-1">{{ $greeting }}, {{ $user->fullname ?: 'Customer' }}</h2>
            <div class="text-secondary">Selamat Datang di Sistem ZH Picture.</div>
        </div>
        <div class="row g-4">

            @can('lihat akun-akuntansi')
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-1">
                        <h5 class="dash-card-title">💰 Finance</h5>
                        <span class="text-secondary">
                            {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                        </span>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        {{-- Ringkasan: total kas & bank + angka bulan ini --}}
                        <div class="row g-3">
                            <div class="col-12 col-xl-4">
                                <div class="dash-total">
                                    <div class="text-secondary">Total Kas &amp; Bank</div>
                                    <div class="dash-total-value {{ $totalCashBank < 0 ? 'text-danger' : 'text-primary' }}">
                                        {{ $rp($totalCashBank) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-8">
                                <div class="row g-3">
                                    <div class="col-12 col-sm-4">
                                        <a href="{{ route('journals.general') }}" class="dash-stat">
                                            <div class="dash-stat-label">📈 Pendapatan</div>
                                            <div class="dash-stat-value {{ $tone($monthlyRevenue) }}">
                                                {{ $rp($monthlyRevenue) }}
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-6 col-sm-4">
                                        <div class="dash-stat">
                                            <div class="dash-stat-label">📥 Kas Masuk</div>
                                            <div class="dash-stat-value text-success">
                                                {{ $rp($cashInThisMonth) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-4">
                                        <div class="dash-stat">
                                            <div class="dash-stat-label">📤 Kas Keluar</div>
                                            <div class="dash-stat-value text-danger">
                                                {{ $rp($cashOutThisMonth) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Saldo per akun --}}
                        <h6 class="dash-section-title">Saldo per akun</h6>

                        <div class="row g-3">
                            @forelse($cashAccounts as $account)
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="dash-account">
                                        <div class="dash-account-icon">
                                            {{ str_contains(strtolower($account['account_name']), 'bank') ? '🏦' : '💵' }}
                                        </div>
                                        <div class="dash-account-info flex-fill">
                                            <div class="dash-account-name">{{ $account['account_name'] }}</div>
                                            <div class="dash-account-balance {{ $account['balance'] < 0 ? 'text-danger' : '' }}">
                                                {{ $rp($account['balance']) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-secondary">Belum ada akun kas atau bank.</div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
            @endcan

        </div>
    </div>
</div>
@endsection