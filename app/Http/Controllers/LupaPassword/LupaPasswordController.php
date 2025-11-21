<?php

namespace App\Http\Controllers\LupaPassword;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

use DB;
use Mail;
use Hash;
use Carbon\Carbon;

use App\Helpers\EncryptionTrait;
use App\Models\User;

class LupaPasswordController extends Controller
{
    use EncryptionTrait;

    public function showLupaPasswordForm(): View
    {
        return view( 'lupa-password.form_lupaPassword' );
    }

    public function submitLupaPasswordForm(Request $request): RedirectResponse
    {
        $request->validate([
            // 'email' => 'required|email|exists:users',
            'email'     => 'required|email:rfc,dns',
            'captcha'   => 'required'
        ],
        [
            'email.required'     => 'email Belum Diisi',
            'email.email'        => 'Format email tidak sesuai',
            'captcha.required'   => 'Captcha Belum Diisi'
        ]);

        if ($request->captcha == $request->captchaReload) {
            $cekEmail = User::where('email', $request->email)->first();

            if($cekEmail == null) {
                return back()->with('email-not-valid', 'Gagal');
            }else {
                DB::table('password_reset_tokens')->where(['email'=> $request->email])->delete();

                $token = Str::random(64);
                DB::table('password_reset_tokens')->insert([
                    'email' => $request->email,
                    'token' => $token,
                    'created_at' => Carbon::now()
                ]);

                Mail::send('lupa-password.emails.template_email_lupaPassword', ['token' => $token, 'name' => ucwords(strtolower($this->decryptData($cekEmail->name)))], function($message) use($request){
                    $message->to($request->email);
                    $message->subject(config('name_apps') . ' ' . '(Informasi Reset Password)');
                });

                return back()->with('link-terkirim', 'Berhasil');
            }
        } else {
            return back()->withInput()->with('invalid-captcha', 'Invalid Captcha');
        }


    }

    public function showResetPasswordForm($token): View
    {
        $getEmail = DB::table('password_reset_tokens')->where(['token' => $token])->first();

        if($getEmail != null) {
            $timestamp1     = Carbon::parse($getEmail->created_at);
            $timestampNow   = Carbon::parse(now())->format('Y-m-d H:i:s');

            $days           = $timestamp1->diffInDays($timestampNow);
            $hours          = $timestamp1->diffInHours($timestampNow) % 24;
            $minutes        = $timestamp1->diffInMinutes($timestampNow) % 60;
            // dd(intval($days) .' Hari '. $hours . ' Jam ' . $minutes . ' Menit');
            $konversi       = ($hours * 60) + $minutes;

            if($konversi > 60) {
                session()->flash('token-expired', 'Token Expired');
                return view('lupa-password.token_expired');
            } else {
                return view('lupa-password.form_lupaPasswordLink', ['token' => $token, 'email' => $getEmail->email]);
            }
        }else{
            session()->flash('token-invalid', 'Invalid Token');
            return view('lupa-password.token_invalid');
        }
    }

    public function submitResetPasswordForm(Request $request): RedirectResponse
    {
        $request->validate([
            // 'email' => 'required|email|exists:users',
            // 'password' => 'required|string|min:8|confirmed',
            'password' => [
                            'required',
                            'string',
                            'min:8',
                            'regex:/[a-z]/',
                            'regex:/[A-Z]/',
                            'regex:/[0-9]/',
                            'regex:/[@$!%*?&]/',
                            'confirmed'
                        ],
            'password_confirmation' => 'required',
            'captcha'   => 'required'
        ],[
            // 'email.required'     => 'email Belum Diisi',
            // 'email.email'        => 'Format email tidak sesuai',
            'password.required'  => 'Password Belum Diisi',
            'password.string'    => 'Password Harus Berupa Teks',
            'password.regex'     => 'Password setidaknya mengandung satu huruf besar, satu huruf kecil, satu symbol, dan satu angka',
            'password.min'       => 'Panjang Password Minimal 8',
            'password.confirmed' => 'Password Konfirmasi tidak sesuai',
            'password_confirmation.required' => 'Password Konfirmasi Belum Diisi',
            'captcha.required' => 'Captcha Belum Diisi'
        ]);

        if ($request->captcha == $request->captchaReload) {
            $updatePassword = DB::table('password_reset_tokens')
                            ->where([
                            'email' => $request->email,
                            'token' => $request->token
                            ])->first();

            if(!$updatePassword){
                return back()->withInput()->with('invalid-token', 'Invalid Token');
            }

            $user = User::where('email', $request->email)
                        ->update(['password' => Hash::make($request->password)]);

            DB::table('password_reset_tokens')->where(['email'=> $request->email])->delete();

            return redirect()->route('login')->with('reset-password', 'Sukses');
        } else {
            return back()->withInput()->with('invalid-captcha', 'Invalid Captcha');
        }

    }
}
