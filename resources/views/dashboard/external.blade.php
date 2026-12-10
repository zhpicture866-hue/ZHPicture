{{-- Simpan di: resources/views/dashboard/external.blade.php --}}
@extends('tablar::page')

@section('content')

<style>
        /* Paksa judul dashboard menjadi dua baris */
.dash-external .container-xl {
    padding-left: 20px;
    padding-right: 20px;
}

.dash-external .page-title {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin-left: 0;
}

.dash-external .row {
    margin-left: 0;
    margin-right: 0;
}

.dash-external .page-title h2 {
    margin-bottom: 4px !important;
}

.dash-external .page-title > div {
    display: block;
    width: 100%;
}
    a.zh-project { color: inherit; text-decoration: none; transition: box-shadow .15s; }
    a.zh-project:hover,
    a.zh-project:focus-visible { color: inherit; text-decoration: none; box-shadow: 0 0 0 2px #000; }
    /* beri jarak supaya konten tidak tertutup header melayang */
    .dash-external {
        margin-top: 5rem;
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
    @media (max-width: 767.98px) {
        .page-wrapper .page-body.dash-external {
            margin-top: 0 !important;
        }

        .dash-external .page-title {
            padding-top: calc(4.5rem + env(safe-area-inset-top, 0px)) !important;
        }
    }
</style>

<div class="page-body dash-external">
<div class="container-xl">
    <div class="page-title mb-4">
        <h2 class="mb-1">{{ $greeting }}, {{ $user->readable_title }} {{ $user->fullname ?: 'Customer' }}</h2>
        <div class="text-secondary">Berikut daftar proyek Anda di ZH Picture.</div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- @if ($incompleteProfile)
        <div class="alert alert-warning">Profil Anda belum lengkap. Mohon lengkapi data diri.</div>
    @endif --}}

    <div class="row g-3">
        @forelse ($projects as $project)
            @php
                // Ganti 'projects.show' dengan nama route detail proyek Anda
                $url = \Illuminate\Support\Facades\Route::has('projects.show')
                    ? route('projects.show', $project->id)
                    : null;
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <a @if ($url) href="{{ $url }}" @endif class="card h-100 {{ $url ? 'zh-project' : '' }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="mw-100">
                                <h3 class="card-title mb-0 text-break">{{ $project->project_name }}</h3>
                            </div>
                            @if (filled($project->project_status))
                                <span class="badge bg-blue text-white">
                                    {{ \Illuminate\Support\Str::headline($project->project_status) }}
                                </span>
                            @endif
                        </div>

                        <div class="text-secondary mt-auto">
                            <div class="mb-1 text-break">
                                <i class="ti ti-map-pin me-1"></i>
                                {{ $project->project_location ?: '-' }}
                            </div>
                            <div>
                                <i class="ti ti-calendar me-1"></i>
                                {{ $project->start_date?->format('d/m/Y') ?? '-' }}
                                s.d.
                                {{ $project->end_date?->format('d/m/Y') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="ti ti-video fs-1 text-secondary"></i>
                        <h3 class="mt-3 mb-1">Belum ada proyek</h3>
                        <div class="text-secondary">Proyek Anda akan tampil di sini.</div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
</div>
@endsection