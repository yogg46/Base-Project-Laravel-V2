<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ config('title_nav') }}</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <link href="{{ asset('displayFileBe/' . config('logo_nav')) }}" rel="icon">

    <link href="{{ asset('support/font/font.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('support/prism/prism.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('support/sweetalert/dist/sweetalert2.min.css') }}" rel="stylesheet" >
    <link href="{{ asset('support/select2/dist/css/select2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('support/summernote/summernote-lite.min.css') }}" rel="stylesheet">
    <link href="{{ asset('support/flatpickr/flatpickr.min.css') }}" rel="stylesheet" type="text/css">

    <style>
        .bg-sidebar {
            background-image: url(../support/img/global/bg-login.png),linear-gradient(180deg, #4c8bbf, #0c5896);
            background-size:cover;
        }
        .bg-footer {
            background: url(../support/img/global/bg-login.png),linear-gradient(180deg, #0c5896, #0c5896);
            background-size:cover;
        }
    </style>

    @livewireStyles
    @stack('style')

</head>

<body>
    <header id="header" class="header fixed-top d-flex align-items-center bg-footer">
        <div class="d-flex align-items-center justify-content-between">
            @include('layouts.services.left-logo')
        </div>

        <div class="search-bar">
            @livewire('part.services.search')
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item d-block d-lg-none"></li>
                <li class="nav-item dropdown">
                    {{-- @livewire('part.services.notification') --}}
                </li>
                <li class="nav-item dropdown pe-3" style="display: flex; justify-content: center; align-items: center;">
                    @include('layouts.services.profile')
                </li>
            </ul>
        </nav>
    </header>

    <aside id="sidebar" class="sidebar bg-sidebar">
        @livewire('part.services.left-menu')
    </aside>

    <main id="main" class="main  min-vh-100" style="background: #fff">
        <section class="section">
            {{ $slot }}
        </section>
    </main>

    <footer id="footer" class="footer bg-footer">
        @livewire('part.services.footer')
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i>
    </a>

    <script src="{{ asset('services/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('services/assets/js/main.js') }}"></script>
    <script src="{{ asset('support/moment/moment.js') }}"></script>
    <script src="{{ asset('support/prism/prism.js') }}"></script>
    <script src="{{ asset('support/sweetalert/js/jquery_3.3.1_jquery.min.js') }}" type="text/javascript" ></script>
    <script src="{{ asset('support/sweetalert/dist/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('support/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('support/dist/js/pages/forms/select2/select2.init.js') }}"></script>
    <script src="{{ asset('support/summernote/summernote-lite.min.js') }}"></script>
    <script src="{{ asset('support/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('support/fullcalendar/dist/index.global.min.js') }}"></script>
    <script src="{{ asset('support/fullcalendar/dist/id.js') }}"></script>

    @livewireScripts
    @stack('script')

</body>

</html>
