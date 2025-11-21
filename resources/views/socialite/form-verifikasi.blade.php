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
    <!-- Favicons -->
    <link href="{{ asset('displayFileFe/' . config('logo_nav')) }}" rel="icon">
    <!-- Google Fonts or Local Font-->
    <!-- <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet"> -->
    <link href="{{ asset('support/font/font.css') }}" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('services/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('services/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <!-- Template Main CSS File -->
    <link href="{{ asset('services/assets/css/style.css') }}" rel="stylesheet">
    <!-- sweetalert CSS Files-->
    <link rel="stylesheet" href="{{ asset('support/sweetalert/dist/sweetalert2.min.css') }}">

    <style>
        .bg-login {
            background-image: url(../support/img/global/bg-login.png), linear-gradient(180deg, #4c8bbf, #0c5896);
            background-size: cover;
        }
    </style>

</head>

<body class="bg-login">
    <main>
        <div class="container">
            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body pt-3">
                                <div class="row">
                                    <div class="col-xl-4 d-flex justify-content-center align-items-center" style="padding-left: 50px; padding-right:50px">
                                        <div>
                                            <span style="color:rgb(20, 5, 55)">
                                                <img src="{{ asset('support/img/reset-password/reset-pass.png') }}" alt="no-image" style="width:100%" />
                                            </span>
                                            <div class="d-grid my-3 text-center">
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <a class="btn btn-danger btn-md" href="{{ route('logout') }}"
                                                        onclick="event.preventDefault(); this.closest('form').submit();" aria-expanded="false">
                                                        <i class="bi bi-box-arrow-left"></i>
                                                        <span>Logout</span>
                                                    </a>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-8">
                                        <h5 class="card-title text-center pb-0 fs-6">
                                            <img src="{{ asset('displayFileFe/' . config('logo_page_login')) }}"
                                                alt="no-image" style="width:90px" />
                                            <br>{{ config('unit') }}
                                            <br>{{ config('sub_unit') }}
                                        </h5>
                                        <p class="text-center small">{{ config('name_apps') }}</p>

                                        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                            <span>Halo <b>{{ $nama }}</b> <p>Data Anda Sedang Diverifikasi Oleh Administrator.</p></span>
                                            <br>
                                            <span>Mohon Menunggu... </span>
                                            <p>Link Verifikasi Akun Anda Akan Dikirim Lewat email</p>
                                            <p><b>{{ $email }}</b></p>
                                            <p> Silahkan Cek email Secara Berkala.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('services/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <!-- Template Main JS File -->
    <script src="{{ asset('services/assets/js/main.js') }}"></script>

    <!-- Captcha JSS Files & sweetalert JS Files -->
    <script type="text/javascript" src="{{ asset('support/jquery-captcha/js/jquery_3.3.1_jquery.min.js') }}"></script>
    <script src="{{ asset('support/sweetalert/dist/sweetalert2.all.min.js') }}"></script>S

    <script type="text/javascript">
        $(document).ready(function() {
            @if(Session::has('success'))
                //
                Swal.fire({
                    icon: 'success',
                    title: '{{ Session::get('success') }}',
                    text: 'Data Sudah Tersimpan',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('FormVerifikasi'))
                //
                Swal.fire({
                    icon: 'info',
                    title: '{{ Session::get('FormVerifikasi') }}',
                    text: 'Data Anda Sedang Di Verifikasi Oleh Administrator',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif
        });
    </script>
</body>
</html>
