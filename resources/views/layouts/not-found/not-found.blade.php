<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>404 - Page</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('displayFileFe/' . config('logo_nav')) }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="">
    <link rel="preconnect" href="" crossorigin>
    <link href="{{ asset('interface/not-found/css2.css') }}" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="{{ asset('interface/not-found/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('interface/not-found/bootstrap-icons.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('interface/not-found/bootstrap.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('interface/not-found/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('support/sweetalert/dist/sweetalert2.min.css') }}">

    @livewireStyles
    @stack('style')
</head>
    <body style="height:100% !important;" class="background-404">
       {{ $slot }}

    <!-- JavaScript fe/assets/Libraries -->
    <script src="{{ asset('interface/not-found/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('interface/not-found/bootstrap.bundle.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="interface/not-found/main.js"></script>
    <script type="text/javascript" src="{{ asset('support/sweetalert/js/jquery_3.3.1_jquery.min.js') }}"></script>
    <script src="{{ asset('support/sweetalert/dist/sweetalert2.all.min.js') }}"></script>

    @livewireScripts
    @stack('script')
</body>

</html>
