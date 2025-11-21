<?php

namespace App\Http\Controllers\Socialite;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Helpers\EncryptionTrait;

use App\Models\User;
use App\Models\Services\PenggunaEksternalModels;

class FormDataController extends Controller
{
    use EncryptionTrait;

    public function showFormData($email): View
    {
        $getData = User::where('email', $email)->first();
        if($getData != null) {
            return view ('socialite.form-data', ['email' => $getData->email, 'nama' => $getData->name]);
        }
    }

    public function submitFormData(Request $request): RedirectResponse
    {
        $request->validate([
            'nik'                   => 'required|string|size:16',
            'nama'                  => 'required',
            'alamat'                => 'required',
            'telp'                  => 'required',
            'password'              => [ 'required', 'string', 'confirmed', Password::min( 8 )
                                        ->mixedCase()
                                        ->letters()
                                        ->numbers()
                                        ->symbols()
                                        ->uncompromised() ],
            'password_confirmation' => 'required',
            'captcha'               => 'required'
        ],[
            'nik.required'          => 'NIK Belum Diisi',
            'nik.size'              => 'NIK Harus 16 Digit',
            'nama.required'         => 'Nama Belum Diisi',
            'alamat.required'       => 'Alamat Belum Diisi',
            'telp.required'         => 'No. Telp Belum Diisi',
            'password.required'     => 'Password Belum Diisi',
            'password.mixed'        => 'Password setidaknya mengandung satu huruf besar, satu huruf kecil, satu symbol, satu angka',
            'password.min'          => 'Panjang Password Min.8',
            'password.confirmed'    => 'Password Konfirmasi tidak sesuai',
            'password.uncompromised'=> 'Password Sudah Sering Digunakan, Mohon Diganti Demi Keamanan Akun Anda',
            'password_confirmation.required' => 'Password konfirmasi Belum diisi',
            'captcha.required'      => 'Captcha Belum Diisi'
        ]);

        if ($request->captcha == $request->captchaReload) {
            $user = User::where('email', $request->email)->update([
                'username'  => hash('sha256', $request->nik),
                'user_name' => $this->encryptData($request->nik),
                'name'      => $this->encryptData($request->nama),
                'password'  => Hash::make($request->password),
                'st_user'   => 'N'
            ]);

            $cekUser    = User::where('email', $request->email)->first();
            $eksternal  = PenggunaEksternalModels::create([
                'id'        => $cekUser->id,
                'nik'       => $this->encryptData($request->nik),
                'nama'      => $this->encryptData($request->nama),
                'alamat'    => $this->encryptData($request->alamat),
                'notelp'    => $this->encryptData($request->telp)
            ]);

            return redirect()->route('form-verifikasi', ['email' => $request->email])->with('success', 'Success');
        }else{
            return back()->withInput()->with('invalid-captcha', 'Invalid Captcha');
        }
    }
}
