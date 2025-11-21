<!DOCTYPE html>
<html>
<head>
    <title>{{ config('name_apps') }}</title>
</head>
<body>
    <span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 16px"><b>Halo, {{ $user->nama }}</b></span>
    <span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 12px">
    <br>
        <p>Akun Anda Batal Diaktivasi dikarenakan ada verifikasi data yang masih belum sesuai, Silahkan Hubungi Administrator Dengan email <b>4fsutisna@gmail.com</b></p>
        <p>Terimakasih</p>
        <p><b>TIM Aplikasi {{ config('name_apps') }}</b></p>
    </span>
</body>
</html>
