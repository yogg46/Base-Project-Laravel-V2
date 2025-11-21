<?php

namespace App\Livewire\Services\GantiPassword;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

use Illuminate\Http\Request;

use Carbon\Carbon;

use App\Models\User;
use App\Models\Services\PegawaiModels;

class GantiPassword extends Component
{

    public $password, $password_confirmation;

    public function SavePassword() {
        $this->validate( [
            'password' => [ 'required', 'string', 'confirmed', Password::min( 8 )
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols()
            ->uncompromised() ],
            'password_confirmation' => 'required'
        ],
        [
            'password.required'  => 'Password Harap Diisi',
            'password.mixed'     => 'Password setidaknya mengandung satu huruf besar, satu huruf kecil, satu symbol, satu angka',
            'password.min'       => 'Panjang Password Min.8',
            'password.confirmed' => 'Password Konfirmasi tidak sesuai',
            'password.uncompromised'=> 'Password Sudah Sering Digunakan, Mohon Diganti Demi Keamanan Akun Anda',
            'password_confirmation.required' => 'Password konfirmasi belum diisi'
        ] );

        $idUser = Auth::user()->id;
        try {
            User::where('id', $idUser)->update([
                'password' => Hash::make($this->password)
            ]);

            $cekPegawai = PegawaiModels::where('id', $idUser)->first();
            if($cekPegawai != null) {
                PegawaiModels::find( $idUser )->update( [
                    'user_input' => Auth::user()->id
                ] );
            }

            $this->successSave();
        } catch ( \Throwable $th ) {
            $this->error();
        }
    }

    public function successSave() {
        $this->dispatch('msgSuksesSimpan');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function render() {
        return view( 'livewire.services.ganti-password.ganti-password' )->layout( 'layouts.services.app' );
    }
}
