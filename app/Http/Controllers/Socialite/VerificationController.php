<?php

namespace App\Http\Controllers\Socialite;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

use App\Helpers\EncryptionTrait;

use App\Models\User;

class VerificationController extends Controller
{
    use EncryptionTrait;

    public function showFormVerifikasi($email): View
    {
        $getData = User::where('email', $email)->first();
        if($getData != null) {
            return view ('socialite.form-verifikasi', ['email' => $getData->email, 'nama' => ucwords(strtolower($this->decryptData($getData->name)))]);
        }
    }
}
