<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title>My ERP V 1.0</title>
    <!-- [Meta] -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description"
        content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
    <meta name="keywords"
        content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
    <meta name="author" content="CodedThemes">

    <!-- [Favicon] icon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
    <!-- [Google Font] Family -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">

    @include('shared.datatable.styles')
    @stack('styles')

    <style>
        body {
            background: #f4f7fb;
        }
    </style>

    {{-- 👇 TAMBAHKAN SWEETALERT CSS DI SINI 👇 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    {{-- sidebar --}}
    @include('partials.sidebar')
    <!-- [ Sidebar ] end -->
    {{-- topbar --}}

    @include('partials.topbar')
    {{-- end topbar --}}
    <div class="pc-container">
        <div class="pc-content">
            {{-- main --}}
            @yield('content')
        </div>
    </div>
    {{-- end main --}}
    @include('partials.footer')

    @include('shared.datatable.scripts')
    @stack('scripts')
    <!-- [Page Specific JS] start -->
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
    <!-- [Page Specific JS] end -->
    <!-- Required Js -->
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    {{-- ... (semua script JS Anda yang lain) ... --}}
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>





    <script>
        layout_change('light');
    </script>




    <script>
        change_box_container('false');
    </script>



    <script>
        layout_rtl_change('false');
    </script>


    <script>
        preset_change("preset-1");
    </script>


    <script>
        font_change("Public-Sans");
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const flashSuccess = @json(session('success'));
            const flashError = @json(session('error'));
            const flashWarning = @json(session('warning'));
            const flashInfo = @json(session('info'));

            if (flashSuccess) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: flashSuccess,
                    timer: 1800,
                    showConfirmButton: false,
                });
            } else if (flashError) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: flashError,
                });
            } else if (flashWarning) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: flashWarning,
                });
            } else if (flashInfo) {
                Swal.fire({
                    icon: 'info',
                    title: 'Info',
                    text: flashInfo,
                });
            }

            document.querySelectorAll('form[data-confirm-delete="true"]').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        icon: 'warning',
                        title: form.dataset.confirmTitle || 'Hapus data?',
                        text: form.dataset.confirmText ||
                            'Data yang dihapus tidak bisa dikembalikan.',
                        showCancelButton: true,
                        confirmButtonText: form.dataset.confirmButton || 'Ya, hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#dc3545',
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>



</body>
<!-- [Body] end -->

</html>
