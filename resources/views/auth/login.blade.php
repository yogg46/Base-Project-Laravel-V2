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
            background-image: url(support/img/global/bg-login.png), linear-gradient(180deg, #4c8bbf, #0c5896);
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

                                    <div class="col-xl-7"
                                        style="padding-top: 50px; padding-bottom: 50px; padding-left:20px">
                                        <span style="color:rgb(20, 5, 55)">
                                            {!! config('deskripsi') !!}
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

                                        <form action="{{ route('login.post') }}" method="post" class="row g-3 needs-validation" novalidate>
                                            @csrf
                                            <div class="col-12">
                                                <label for="username" class="form-label">Username</label>
                                                <div class="input-group">
                                                    <div class="input-group has-validation">
                                                        <input name="username" id="username" type="text" value="{{ old('username') }}"
                                                            class="form-control" autocomplete="off" placeholder="Masukkan Username">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-person"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                @error('username')
                                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-12">
                                                <label for="password" class="form-label">Password</label>
                                                <div class="input-group">
                                                    <div class="input-group has-validation">
                                                        <input name="password" id="password" type="password"
                                                            class="form-control" autocomplete="off"
                                                            placeholder="Masukkan Password">
                                                        <span class="input-group-text" onclick="password_show_hide()">
                                                            <i class="bi bi-eye" id="show_eye"></i>
                                                            <i class="bi bi-eye-slash d-none" id="hide_eye"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                @error('password')
                                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12" style="text-align: center">Masukkan Captcha</div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-5" style="text-align: center">
                                                    <canvas id="canvas"></canvas>
                                                    <input type="hidden" name="captchaReload" id="captchaReload"
                                                        class="form-control" readonly>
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

                                            <div class="text-center">
                                                {{-- <a href="/auth/google" type="button" type="button" class="btn btn-danger"><i class="bi bi-google"></i>&nbsp;Login With Google</a> --}}
                                                <button type="submit" class="btn btn-success">
                                                    <i class="bi bi-arrow-bar-right"></i>&nbsp;Masuk
                                                </button>
                                                <a href="{{ route('home') }}" type="button" type="button" class="btn btn-secondary"><i class="bi bi-arrow-return-left"></i>&nbsp;Agenda</a>
                                            </div>

                                            <div class="row mt-3 text-center">
                                                <h6 class="mb-1"><a href="{{ route('lupa.password.get') }}">Lupa Password ?</a></h6>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class=" row text-center">
                                    <lottie-player src="{{ asset('support/animasi/solo.json') }}" background="transparent" speed="1" loop autoplay></lottie-player>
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
    <!-- Template animasi JS File -->
    <script src="{{ asset('support/animasi/lottie-player.js')}}"></script>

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
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            @if(Session::has('GagalLogin'))
                //
                Swal.fire({
                    icon: 'warning',
                    title: '{{ Session::get('GagalLogin') }}',
                    text: 'User/Password/Captcha Tidak Sesuai',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('BelumAktif'))
                //
                Swal.fire({
                    icon: 'warning',
                    title: '{{ Session::get('BelumAktif') }}',
                    text: 'User Tidak Aktif',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('BelumVerifikasi'))
                //
                Swal.fire({
                    icon: 'warning',
                    title: '{{ Session::get('BelumVerifikasi') }}',
                    text: 'User Belum Terverifikasi',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('SuksesLogout'))
                //
                Swal.fire({
                    icon: 'success',
                    title: '{{ Session::get('SuksesLogout') }}',
                    text: 'Terima Kasih',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('reset-password'))
                //
                Swal.fire({
                    icon: 'success',
                    title: '{{ Session::get('reset-password') }}',
                    text: 'Reset password berhasil',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif

            @if(Session::has('BatalRegistrasi'))
                //
                Swal.fire({
                    icon: 'error',
                    title: '{{ Session::get('BatalRegistrasi') }}',
                    text: '',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 3000
                });
            @endif
        });
    </script>
</body>
</html>
