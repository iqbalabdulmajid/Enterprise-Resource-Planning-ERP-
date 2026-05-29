<div class="row mb-4 pb-3 border-bottom">
    <div class="col-6">
        <h3 class="fw-bold mb-0 text-primary">{{ \App\Models\Setting::get('company_name', 'PT. Global Sinergi Utama') }}</h3>
        <p class="text-muted-print small mb-0">
            {!! nl2br(e(\App\Models\Setting::get('company_address', "Jl. Jenderal Sudirman No. 86, Senayan\nJakarta Selatan, 12190"))) !!}<br>
            Telp: {{ \App\Models\Setting::get('company_phone', '+62 (21) 555-0199') }} | Email: {{ \App\Models\Setting::get('company_email', 'info@globalsinergi.co.id') }}
        </p>
    </div>
    <div class="col-6 text-end">
        <h2 class="fw-bold text-uppercase mb-1" style="letter-spacing: 2px;">@yield('document_title')</h2>
        <span class="fs-5 fw-bold text-primary">@yield('document_number')</span>
    </div>
</div>
