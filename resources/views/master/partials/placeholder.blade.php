<div class="card master-placeholder-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
        <div>
            <h2 class="mb-1 fw-semibold">{{ $title }} - {{ ucfirst($page) }}</h2>
            <p class="text-muted mb-0">Halaman ini masih dalam tahap slicing UI untuk modul Master.</p>
        </div>
        <span class="badge rounded-pill px-3 py-2 text-primary bg-light-primary fw-semibold">In Progress</span>
    </div>

    <div class="placeholder-shell">
        <div class="placeholder-line lg"></div>
        <div class="placeholder-line"></div>
        <div class="placeholder-line"></div>
        <div class="placeholder-line sm"></div>
    </div>

    <div class="d-flex gap-2 mt-4 flex-wrap">
        <a href="{{ route('master.ui', ['feature' => $module, 'page' => 'index']) }}"
            class="btn btn-primary btn-sm placeholder-btn">
            Buka Index
        </a>
        <a href="{{ route('master.ui', ['feature' => $module, 'page' => 'create']) }}"
            class="btn btn-light btn-sm placeholder-btn">
            Buka Create
        </a>
    </div>
</div>

@once
    @push('styles')
        <style>
            .master-placeholder-card {
                border: 1px solid #e5eaf2;
                border-radius: 14px;
                box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
                background: #fff;
            }

            .master-placeholder-card .placeholder-shell {
                border: 1px dashed #d8e1ef;
                border-radius: 12px;
                background: linear-gradient(180deg, #fbfdff 0%, #f8fbff 100%);
                padding: 1rem;
            }

            .master-placeholder-card .placeholder-line {
                height: 10px;
                border-radius: 999px;
                background: #dbe6f6;
                margin-bottom: .7rem;
                width: 88%;
            }

            .master-placeholder-card .placeholder-line.lg {
                width: 96%;
                height: 14px;
            }

            .master-placeholder-card .placeholder-line.sm {
                width: 42%;
                margin-bottom: 0;
            }

            .master-placeholder-card .placeholder-btn {
                border-radius: .6rem;
                font-weight: 600;
                min-width: 104px;
            }
        </style>
    @endpush
@endonce
