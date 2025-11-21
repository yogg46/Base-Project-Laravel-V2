<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  {{-- <meta http-equiv="refresh" content="60"/> --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('title_nav') }}</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('displayFileFe/' . config('logo_nav')) }}" rel="icon">

  <link href="{{ asset('support/font/font.css') }}" rel="stylesheet">

  <!-- Vendor CSS Files -->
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
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="{{ asset('displayFileFe/' . config('logo_nav')) }}" alt="">
        <span class="d-none d-lg-block">{{ config('akronim') }}</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

  </header>

  <aside id="sidebar" class="sidebar bg-sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        {{-- <li class="nav-item">
            <a wire:navigate class="nav-link {{ Route::current()->getName() == 'dashboard' ? '':'collapsed'}}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span >Dashboard</span>
            </a>
        </li> --}}
        <li class="nav-item">
        <span class="nav-link collapsed">
            <div class="row mt-3">
                <div class="card-body pb-0" style="text-align: center">
                    <img src="{{ asset('displayFileFe/' . config('logo_branding')) }}" alt="" style="width:80%">
                    <span class="text-start mb-1" style="text-align: center">{{ config('name_apps') }}</span>
                </div>
            </div>
        </span>
        <li class="nav-item">
            <span class="nav-link collapsed">
                <div class="row mt-3">
                    <div class="card-body pb-0">
                        <h6 class="text-start mb-1">Keterangan Warna :</h6>
                        <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-primary" style="font-size: 14px">Diajukan</span>
                        </div>
                        <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-success" style="font-size: 14px">Disetujui</span>
                        </div>
                        {{-- <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-danger" style="font-size: 14px">Ditolak</span>
                        </div>
                        <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-warning" style="font-size: 14px">Dibatalkan</span>
                        </div> --}}
                    </div>
                </div>
            </span>
        </li>

    </ul>
  </aside>

  <main id="main" class="main">
    <section class="section">
      <div class="row">
            {{ $slot }}
      </div>
    </section>
  </main>

  <footer id="footer" class="footer bg-footer">
    <div class="copyright" style="text-align: right; padding-right: 35px">
        <span style="font-style: italic; color: yellow">{{ config('instansi') }}</span> <span style="color: white">&copy; Copyright</span> <strong><span style="color: white">NiceAdmin</span></strong><span style="color: white">. All Rights Reserved</span>
    </div>
    <div class="credits" style="text-align: right; padding-right: 35px; color: white">
        Designed by <a href=""><span style="color: yellow">BootstrapMade</span></a>
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
    <script src="{{ asset('services/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
    <script src="{{ asset('services/assets/js/main.js') }}"></script>
    <script src="{{ asset('support/moment/moment.js') }}"></script>
    <script src="{{ asset('support/prism/prism.js') }}"></script>
    <script src="{{ asset('support/sweetalert/js/jquery_3.3.1_jquery.min.js') }}" type="text/javascript" ></script>
    <script src="{{ asset('support/sweetalert/dist/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('support/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('support/dist/js/pages/forms/select2/select2.init.js') }}"></script>
    <script src="{{ asset('support/fullcalendar/dist/index.global.min.js') }}"></script>
    <script src="{{ asset('support/fullcalendar/dist/id.js') }}"></script>

    @livewireScripts
    @stack('script')
</body>

</html>
