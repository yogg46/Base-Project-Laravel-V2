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

                                    <div class="col-xl-7"S style="padding-top: 20px; padding-bottom: 20px; padding-left:120px">
                                        <span style="color:rgb(20, 5, 55)">
                                            <img src="{{ asset('support/img/reset-password/sent-link.png') }}" alt="no-image" style="width:70%" />
                                        </span>
                                    </div>

                                    <div class="col-xl-1"></div>

                                    <div class="col-xl-4">
                                        <h5 class="card-title text-center pb-0 fs-6">
                                            <img src="{{ asset('displayFileFe/' . config('logo_page_login')) }}"
                                                alt="no-image" style="width:90px" />
                                            <br>{{ config('unit') }}
                                            <br>{{ config('sub_unit') }}
                                        </h5>
                                        <p class="text-center small">{{ config('name_apps') }}</p>

                                        <form action="{{ route('lupa.password.post') }}" method="post">
                                            @csrf

                                            <div class="row gy-2 overflow-hidden">

                                                <div class="col-12">
                                                    <div class="form-floating mb-1">
                                                        <input type="text" class="form-control" name="email" id="email" autocomplete="off" value="{{ old('email') }}">
                                                        <label for="email" class="form-label">{{ __('Masukkan Email') }}</label>
                                                    </div>
                                                    @error('email')
                                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-12" style="text-align: center">Masukkan Captcha<span style="color: red">*</span></div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-5" style="text-align: center">
                                                        <canvas id="canvas"></canvas>
                                                        <input type="hidden" name="captchaReload" id="captchaReload" class="form-control" readonly>
                                                    </div>
                                                    <div class="col-md-7 mt-2">
                                                        <div class="input-group has-validation">
                                                            <button id="reloadCaptcha" type="button" class="btn btn-danger">
                                                                <i class="bi bi-arrow-clockwise"></i>
                                                            </button>
                                                            <input name="captcha" id="captcha" type="text" class="form-control" autocomplete="off" placeholder="Captcha">
                                                        </div>
                                                        @error('captcha')
                                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="d-grid my-3">
                                                        <button class="btn btn-primary btn-md" type="submit">Kirim Tautan Reset Password</button>
                                                    </div>
                                                    <h6 class="mb-1"><a href="{{ route('login') }}">Kembali Ke Login</a></h6>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('services/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('services/assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <!-- Template Main JS File -->
    <script src="{{ asset('services/assets/js/main.js') }}"></script>
    <!-- Template Animate JS File -->
    <script src="{{ asset('support/animate/lottie-player.js')}}"></script>

    <!-- Captcha JSS Files & sweetalert JS Files -->
    <script type="text/javascript" src="{{ asset('support/jquery-captcha/js/jquery_3.3.1_jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('support/jquery-captcha/js/jquery-captcha.js') }}"></script>
    <script src="{{ asset('support/sweetalert/dist/sweetalert2.all.min.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            const captcha = new Captcha($('#canvas'), {
                length: 5,
                width: 160,
                height: 70,
                font: 'bold 23px Arial',
                resourceType: 'aA0',
                resourceExtra: [],
                clickRefresh: false,
                autoRefresh: true,
                caseSensitive: true
            });
            document.getElementById("captchaReload").value = captcha.getCode();

            $('#reloadCaptcha').on('click', function() {
                captcha.refresh();
                document.getElementById("captchaReload").value = captcha.getCode();
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            @if(Session::has('link-terkirim'))
                //
                Swal.fire({
                    icon: 'success',
                    title: '{{ Session::get('link-terkirim') }}',
                    text: 'Link berhasil dikirim, silahkan cek email anda',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('email-not-valid'))
                //
                Swal.fire({
                    icon: 'error',
                    title: '{{ Session::get('email-not-valid') }}',
                    text: 'email tidak ditemukan !',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('invalid-captcha'))
                //
                Swal.fire({
                    icon: 'error',
                    title: '{{ Session::get('invalid-captcha') }}',
                    text: 'Captcha Tidak Sesuai !',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif
        });
    </script>
</body>
</html>
