<?php

namespace App\Livewire\Services\Profile;

use App\Models\User;

use Livewire\Component;
use Illuminate\Validation\Rule;
use App\Helpers\EncryptionTrait;

use Illuminate\Support\Facades\Auth;

use App\Models\Services\PegawaiModels;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rules\Password;
use App\Models\Services\PenggunaEksternalModels;
use Livewire\Attributes\Layout;

#[Layout('layouts.services.app')]
class Profile extends Component {

    use EncryptionTrait;

    public $getIdUser, $email, $nama, $nik, $alamat, $telp, $nip, $jabatan;

    public function mount()
    {
        $this->getIdUser      = Auth::user()->id;
        $this->getData        = User::where( 'id', $this->getIdUser )->first();
        $this->email          = $this->getData->email;

        if(Auth::user()->roles == 1 || Auth::user()->roles == 2 || Auth::user()->roles == 3)
        {
            $this->userInternal   = PegawaiModels::where( 'id', $this->getIdUser )->first();
            if($this->userInternal != null) {
                $this->nip            = ucwords(strtolower($this->decryptData($this->userInternal->nip)));
                $this->nama           = $this->decryptData($this->userInternal->nama);
                $this->jabatan        = $this->decryptData($this->userInternal->jabatan);
                // $this->nama           = ucwords(strtolower($this->decryptData($this->userInternal->nama)));
                // $this->jabatan        = ucwords(strtolower($this->decryptData($this->userInternal->jabatan)));
            }

        } elseif(Auth::user()->roles == 5) {
            $this->userEksternal  = PenggunaEksternalModels::where( 'id', $this->getIdUser )->first();
            if($this->userEksternal != null) {
                $this->nik            = ucwords(strtolower($this->decryptData($this->userEksternal->nik)));
                $this->nama           = $this->decryptData($this->userEksternal->nama);
                $this->alamat         = $this->decryptData($this->userEksternal->alamat);
                // $this->nama           = ucwords(strtolower($this->decryptData($this->userEksternal->nama)));
                // $this->alamat         = ucwords(strtolower($this->decryptData($this->userEksternal->alamat)));
                $this->telp           = ucwords(strtolower($this->decryptData($this->userEksternal->notelp)));
            }
        }
    }

    public function SaveProfile() {
        $cekMail = User::where('id', $this->getIdUser)->first();

        if(Auth::user()->roles == 1 || Auth::user()->roles == 2 || Auth::user()->roles == 3) {
            if($cekMail->email == $this->email && $cekMail->id == $this->getIdUser) {
                $rules = ([
                    'email'              => ['required', 'string', 'email', 'max:255']
                ]);
                $messages = ([
                    'email.required'     => 'email Belum Diisi',
                    'email.email'        => 'Format email tidak sesuai',
                    'email.max'          => 'Panjang Maksimal email 255'
                ]);
                $this->validate($rules, $messages);
            } else {
                $rules = ([
                    'email'              => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)]
                ]);
                $messages = ([
                    'email.required'     => 'email Belum Diisi',
                    'email.email'        => 'Format email tidak sesuai',
                    'email.max'          => 'Panjang Maksimal email 255',
                    'email.unique'       => 'email sudah ada/terpakai'
                ]);
                $this->validate($rules, $messages);
            }
        }elseif(Auth::user()->roles == 5) {
            if($cekMail->email == $this->email && $cekMail->id == $this->getIdUser) {
                $rules = ([
                    'email'              => ['required', 'string', 'email', 'max:255'],
                    'nama'               => 'required',
                    'nik'                => 'required',
                    'alamat'             => 'required',
                    'telp'               => 'required'
                ]);
                $messages = ([
                    'email.required'     => 'email Belum Diisi',
                    'email.email'        => 'Format email tidak sesuai',
                    'email.max'          => 'Panjang Maksimal email 255',
                    'nama.required'      => 'Masukkan Nama',
                    'nik.required'       => 'Masukkan NIK',
                    'alamat.required'    => 'Masukkan Alamat',
                    'telp.required'      => 'Masukkan No. Telp'
                ]);
                $this->validate($rules, $messages);
            } else {
                $rules = ([
                    'email'              => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
                    'nama'               => 'required',
                    'nik'                => 'required',
                    'alamat'             => 'required',
                    'telp'               => 'required'
                ]);
                $messages = ([
                    'email.required'     => 'email Belum Diisi',
                    'email.email'        => 'Format email tidak sesuai',
                    'email.max'          => 'Panjang Maksimal email 255',
                    'email.unique'       => 'email sudah ada/terpakai',
                    'nama.required'      => 'Masukkan Nama',
                    'nik.required'       => 'Masukkan NIK',
                    'alamat.required'    => 'Masukkan Alamat',
                    'telp.required'      => 'Masukkan No. Telp'
                ]);
                $this->validate($rules, $messages);
            }
        }

        try {

            if(Auth::user()->roles == 1 || Auth::user()->roles == 2 || Auth::user()->roles == 3) {
                User::find( $this->getIdUser )->update( [
                    'name'   => $this->encryptData(strtolower($this->nama)),
                    'email'  => $this->email
                ] );

                $cekPegawai = PegawaiModels::where('id', $this->getIdUser)->first();
                if($cekPegawai != null) {
                    PegawaiModels::find( $this->getIdUser )->update( [
                        'nip'     => $this->encryptData(strtolower($this->nip)),
                        'nama'    => $this->encryptData(strtolower($this->nama)),
                        'jabatan' => $this->encryptData(strtolower($this->jabatan))
                    ] );
                }

            }elseif(Auth::user()->roles == 5) {
                 User::find( $this->getIdUser )->update( [
                    'name'   => $this->encryptData(strtolower($this->nama)),
                    'email'  => $this->email
                ] );

                $cekPegawai = PenggunaEksternalModels::where('id', $this->getIdUser)->first();
                if($cekPegawai != null) {
                    PenggunaEksternalModels::find( $this->getIdUser )->update( [
                        'nik'    => $this->encryptData(strtolower($this->nik)),
                        'nama'   => $this->encryptData(strtolower($this->nama)),
                        'alamat' => $this->encryptData(strtolower($this->alamat)),
                        'notelp' => $this->encryptData(strtolower($this->telp))
                    ] );
                }
            }

            $this->successSave();
            $this->clearForm();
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

    public function clearForm()
    {
        $this->reset('nama');
        $this->mount();
    }

    public function render() {
        return view( 'livewire.services.profile.profile' );
    }
}
