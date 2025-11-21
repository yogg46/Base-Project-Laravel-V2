<?php

namespace App\Http\Controllers\Socialite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

use Exception;
use Carbon\Carbon;

use App\Helpers\EncryptionTrait;

use App\Models\Services\SocialAccountModels;
use App\Models\User;

class SocialiteController extends Controller
{
    use EncryptionTrait;

    public function redirectToProvider($provider)
    {
        try {
            return Socialite::driver($provider)->redirect();
        } catch (\Throwable $th) {
            return redirect()->route('not-found');
        }
    }

    public function handleProvideCallback($provider)
    {
        try {
            $user       = Socialite::driver($provider)->stateless()->user();
            $authUser   = $this->findOrCreateUser($user, $provider);

            Auth::login($authUser, true);
            Session::put('provider', $provider);

            $cekMail    = User::where('email', $authUser->email)->first();
            if ($cekMail != null ) {
                if($cekMail->st_user == 'R') {
                    return redirect()->route('form-data', ['email' => $cekMail->email])->with(['FormData' => 'Success']);
                } elseif ($cekMail->st_user == 'N') {
                    return redirect()->route('form-verifikasi', ['email' => $cekMail->email])->with(['FormVerifikasi' => 'Informasi']);
                } elseif ($cekMail->st_user == 'Y') {
                    return redirect()->intended('dashboard')->with(['SuksesLogin' => 'Login Berhasil']);
                }
            }
        } catch (Exception $e) {
            return redirect()->back();
        }
    }

    public function findOrCreateUser($socialUser, $provider)
    {
        $socialAccount = SocialAccountModels::where('provider_id', $socialUser->getId())
            ->where('provider_name', $provider)
            ->first();

        if ($socialAccount != null) {
            $user = User::where('id', $socialAccount->user_id)->first();
            return $user;

        } else {

            $user = User::where('email', $socialUser->getEmail())->first();

            $user_name = $socialUser->getEmail();
            $encryptedusername = $this->encryptData($user_name);

            $name = $socialUser->getName();
            $encryptedname = $this->encryptData($name);

            if ($user == null) {
                $user = User::create([
                    'username'          => hash('sha256', $socialUser->getEmail()),
                    'user_name'         => $encryptedusername,
                    'email'             => $socialUser->getEmail(),
                    'name'              => $encryptedname,
                    'email_verified_at' => Carbon::now(),
                    'roles'             => 4,
                    'st_user'           => 'R'
                ]);
            }

            $getId = User::where('email', $socialUser->getEmail())->first();
            SocialAccountModels::create([
                'user_id'       => $getId->id,
                'provider_id'   => $socialUser->getId(),
                'provider_name' => $provider
            ]);

            return $user;
        }
    }
}
