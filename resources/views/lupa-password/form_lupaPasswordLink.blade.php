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
                                    <div class="col-xl-5" style="padding-top: 50px; padding-bottom: 50px; padding-left:50px">
                                        <span style="color:rgb(20, 5, 55)">
                                            <img src="{{ asset('support/img/reset-password/reset-pass.png') }}" alt="no-image" style="width:100%" />
                                        </span>
                                    </div>

                                    <div class="col-xl-1"></div>

                                    <div class="col-xl-6">
                                        <h5 class="card-title text-center pb-0 fs-6">
                                            <img src="{{ asset('displayFileFe/' . config('logo_page_login')) }}"
                                                alt="no-image" style="width:90px" />
                                            <br>{{ config('unit') }}
                                            <br>{{ config('sub_unit') }}
                                        </h5>
                                        <p class="text-center small">{{ config('name_apps') }}</p>

                                        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                            <span>Masukkan Password Baru Anda</span>
                                        </div>

                                        <form action="{{ route('reset.password.post') }}" method="post" class="row g-3 needs-validation" novalidate>
                                            @csrf

                                            <input type="hidden" name="token" value="{{ $token }}">
                                            <input type="hidden" name="email" value="{{ $email }}">

                                            <div class="row gy-2 overflow-hidden">
                                                <div class="row mb-3">
                                                    <label for="email" class="col-sm-4 col-form-label">email Anda</label>
                                                    <div class="col-sm-8">
                                                        <div class="alert border-success alert-dismissible fade show" role="alert">
                                                            {{ $email }}
                                                          </div>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label for="password" class="col-sm-4 col-form-label">Password<span style="color: red">*</span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <div class="input-group">
                                                            <input type="password" name="password" id="password" class="form-control" autocomplete="off">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" onclick="password_show_hide();">
                                                                    <i class="bi-eye" id="show_eye"></i>
                                                                    <i class="bi-eye-slash d-none" id="hide_eye"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        @error('password')
                                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label for="password_confirmation" class="col-sm-4 col-form-label">Ulangi Password<span style="color: red">*</span>
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <div class="input-group">
                                                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="off">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text" onclick="password_show_hide_confirm();">
                                                                    <i class="bi-eye" id="show_eye_x"></i>
                                                                    <i class="bi-eye-slash d-none" id="hide_eye_x"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        @error('password_confirmation')
                                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                        @enderror
                                                    </div>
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
                                                        <div class="d-grid my-3">
                                                            <button class="btn btn-primary btn-md" type="submit">Reset Password</button>
                                                        </div>
                                                    </div>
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
        function password_show_hide() {
            var x = document.getElementById("password");
            var show_eye = document.getElementById("show_eye");
            var hide_eye = document.getElementById("hide_eye");
            hide_eye.classList.remove("d-none");
            if (x.type === "password") {
                x.type = "text";
                show_eye.style.display = "none";
                hide_eye.style.display = "block";
            } else {
                x.type = "password";
                show_eye.style.display = "block";
                hide_eye.style.display = "none";
            }
        }

        function password_show_hide_confirm() {
            var xx = document.getElementById("password_confirmation");
            var show_eye_x = document.getElementById("show_eye_x");
            var hide_eye_x = document.getElementById("hide_eye_x");
            hide_eye_x.classList.remove("d-none");
            if (xx.type === "password") {
                xx.type = "text";
                show_eye_x.style.display = "none";
                hide_eye_x.style.display = "block";
            } else {
                xx.type = "password";
                show_eye_x.style.display = "block";
                hide_eye_x.style.display = "none";
            }
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            @if(Session::has('invalid-token'))
                //
                Swal.fire({
                    icon: 'error',
                    title: '{{ Session::get('invalid-token') }}',
                    text: 'Token Tidak Sesuai !',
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
