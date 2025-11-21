<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

use App\Models\User;
use App\Models\Services\SocialAccountModels;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        } else {
            return view('auth.login');
        }
    }

    public function login(Request $req)
    {           
        $rules = [
            'username'  => 'required',
            'password'  => 'required',
            'captcha'   => 'required'
        ];
        $messages = [
            'username.required' => 'Username Belum Diisi',
            'password.required' => 'Password Belum Diisi',
            'captcha.required'  => 'Captcha Belum Diisi'
        ];
        $req->validate($rules, $messages);

        $hashedUsername = hash('sha256', $req->username);
        $credentials = [
            'username'      => $hashedUsername,
            'password'      => $req->password,
        ];

        if ($req->captcha == $req->captchaReload and Auth::attempt($credentials)) {
            $cekStatus = User::where('username', $hashedUsername)->first();
            $status = $cekStatus->st_user;

            if ($status == 'N') {
                $LogAksi        = 'Login';
                $Keterangan     = 'Gagal Login, User Tidak Aktif';
                $getUser        = $req->username;
                \LogNote::LogGagalLogin('Gagal Login', $LogAksi, $Keterangan, $getUser);

                Auth::logout();
                return redirect()->route('login')->with(['BelumAktif' => 'Gagal Login']);

            } elseif ($status == 'Y') {
                $LogAksi        = 'Login';
                $Keterangan     = 'Berhasil Login';
                $getUser        = $req->username;
                \LogNote::LogLogin('Login', $LogAksi, $Keterangan, $getUser);

                // $coba = Auth::user();
                // dd($coba);

                return redirect()->intended('dashboard')->with(['SuksesLogin' => 'Login Berhasil']);

            } elseif ($status == 'R') {
                $LogAksi        = 'Login';
                $Keterangan     = 'Gagal Login, Status User Belum Terverifikasi';
                $getUser        = $req->username;
                \LogNote::LogGagalLogin('Gagal Login', $LogAksi, $Keterangan, $getUser);

                Auth::logout();
                return redirect()->route('login')->with(['BelumVerifikasi' => 'Gagal Login']);
            }
        }

        $LogAksi        = 'Login';
        $Keterangan     = 'Gagal Login, Username/Password/Captcha Tidak Sesuai';
        $getUser        = $req->username;
        \LogNote::LogGagalLogin('Gagal Login', $LogAksi, $Keterangan, $getUser);

        return redirect()->route('login')->with(['GagalLogin' => 'Gagal Login']);
    }

    public function logout(Request $req)
    {
        $LogAksi        = 'Logout';
        $Keterangan     = 'Logout Berhasil, Berhasil Logout';
        $getUser        = $req->username;
        \LogNote::LogLogout('Logout', $LogAksi, $Keterangan, $getUser);

        Cache::flush();
        Session::flush();
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route('login')->with(['SuksesLogout' => 'Logout Berhasil']);
    }

     public function batal(Request $req)
    {
        $LogAksi        = 'Batal Registrasi';
        $Keterangan     = 'Tidak Melengkapi Data Dukung Registrasi';
        $getUser        = $req->username;
        \LogNote::LogBatalRegistrasi('Batal Registrasi', $LogAksi, $Keterangan, $getUser);

        Cache::flush();
        Session::flush();        
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route('login')->with(['BatalRegistrasi' => 'Batal Registrasi']);
    }

    // Login Tanpa Enkripsi
    // public function login(Request $req)
    // {
    //     $req->validate([
    //         'username'  => 'required',
    //         'password'  => 'required',
    //         'captcha'   => 'required'
    //     ],[
    //         'username.required' => 'username Belum Diisi',
    //         'password.required' => 'Password Belum Diisi',
    //         'captcha.required'  => 'Captcha Belum Diisi'
    //     ]);

    //     $credentials = $req->only('username', 'password');

    //     if ($req->captcha == $req->captchaReload and Auth::attempt($credentials)) {

    //         $cekStatus = User::where('username', $req->username)->first();
    //         $status = $cekStatus->st_user;

    //         if ($status == 'N') {
    //             $LogAksi        = 'Login';
    //             $Keterangan     = 'Gagal Login, User Tidak Aktif';
    //             $getUser        = $req->username;
    //             \LogNote::LogGagalLogin('Gagal Login', $LogAksi, $Keterangan, $getUser);

    //             Auth::logout();
    //             return redirect()->route('login')->with(['BelumAktif' => 'Gagal Login']);

    //         } elseif ($status == 'Y') {
    //             $LogAksi        = 'Login';
    //             $Keterangan     = 'Berhasil Login';
    //             $getUser        = $req->username;
    //             \LogNote::LogLogin('Login', $LogAksi, $Keterangan, $getUser);

    //             return redirect()->intended('dashboard')->with(['SuksesLogin' => 'Login Berhasil']);

    //         } elseif ($status == 'R') {
    //             $LogAksi        = 'Login';
    //             $Keterangan     = 'Gagal Login, Status User Belum Terverifikasi';
    //             $getUser        = $req->username;
    //             \LogNote::LogGagalLogin('Gagal Login', $LogAksi, $Keterangan, $getUser);

    //             Auth::logout();
    //             return redirect()->route('login')->with(['BelumVerifikasi' => 'Gagal Login']);
    //         }
    //     }

    //         $LogAksi        = 'Login';
    //         $Keterangan     = 'Gagal Login, Username/Password/Captcha Tidak Sesuai';
    //         $getUser        = $req->username;
    //         \LogNote::LogGagalLogin('Gagal Login', $LogAksi, $Keterangan, $getUser);

    //         return redirect()->route('login')->with(['GagalLogin' => 'Gagal Login']);
    // }

}
