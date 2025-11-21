{{-- <h2>{{ config('name_apps') }}</h2> --}}

<span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 16px"><h2>Hallo, {{ $name }}</h2></span>
<span style="font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 12px">
    Kami menerima permintaan untuk mereset kata sandi akun anda. Jika anda membuat permintaan ini, silakan klik tautan di bawah untuk mengatur ulang kata sandi anda :

    <br><a href="{{ route('reset.password.get', $token) }}">Reset Password</a> <span style="font-style: italic">(Link Berlaku Selama 60 Menit)</span>

    <p>Jika anda tidak meminta pengaturan ulang kata sandi ini, abaikan email ini. Kata sandi anda tidak akan berubah.</p>

    <br>
    Terima kasih,
    <p>Tim Support [{{ config('name_apps') }}]</p>
</span>

