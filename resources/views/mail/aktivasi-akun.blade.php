<!DOCTYPE html>
<html>
<head>
    <title>{{ config('name_apps') }}</title>
</head>
<body>
    <span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 16px"><b>Halo, {{ $user->nama }}</b></span>
    <span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 12px">
    <br>
        <p>Akun Anda Sudah Aktif dan Dapat Digunakan.</p>
        <p>
            Silahkan Login Menggunakan NIK dan Password Yang Anda Daftarkan. Link Akses : 
            <a href="http://localhost:8000/afs" target="_blank">http://localhost:8000/afs</a>
        </p>
        {{-- <p>Akun anda sudah dapat digunakan. Data Akun anda sebagai berikut : </p> --}}
        {{-- <p>username : {{ $user->email }}</p>
        <p>password : {{ $user->passGenerate }}</p> --}}
        <p>Anda Juga Dapat Login Menggunakan Akun e-mail Google Yang Anda Daftarkan Dengan Cara, Pilih Tombol Login With Google Pada Form Login.</p>
        {{-- <p>Harap Segera Mengganti User Password Anda, Untuk Keamanan Akun Anda.</p> --}}
        <p>Terimakasih</p>
        <p><b>TIM Aplikasi {{ config('name_apps') }}</b></p>
    </span>
</body>
</html>
