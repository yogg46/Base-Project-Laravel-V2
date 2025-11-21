<?php

namespace App\Livewire\Services\Akun;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

use App\Helpers\EncryptionTrait;

use App\Models\User;
use App\Models\Services\PenggunaEksternalModels;
use App\Models\Services\RoleModels;
use App\Models\Services\InstansiModels;

use App\Mail\AktivasiAkun;
use App\Mail\BatalAktivasiAkun;
use App\Mail\HapusAkun;


class AkunEksternal extends Component
{

    use WithPagination, WithoutUrlPagination, EncryptionTrait;

    public $IdUser, $idView, $username, $email, $nama, $role, $status, $passwordGenerate, $nik, $alamat, $telp;
    public $usernameReset, $password;
    public $progressBar;

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'st_user';

    #[Url(history:true)]
    public $sortDir = 'ASC';

    #[Url(history:true)]
    public $search = '';

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function setSortBy($sortByField)
    {
        if($this->sortBy === $sortByField){
            $this->sortDir = ($this->sortDir == "ASC") ? 'DESC' : "ASC";
            return;
        }

        $this->sortBy = $sortByField;
        $this->sortDir = 'ASC';
    }

    public function confirmAktif($id)
    {
        $DataID = User::where('id', $id)->first();
        if($DataID->st_user == 'N') {
            $this->dispatch('msgAktif', ['id' => $DataID->id, 'username'=> ucwords(strtolower($this->decryptData($DataID->user_name)))]);

        }elseif($DataID->st_user == 'Y') {
            $this->dispatch('msgNoAktif', ['id' => $DataID->id, 'username'=> ucwords(strtolower($this->decryptData($DataID->user_name)))]);
        }
        $this->progressBar = 'Y';
    }

    public function AktifkanUser($id)
    {
        $IdSet = $id;
        $DataID = User::where('id', $id)->first();

        if($DataID->st_user == 'N') {
            $this->successSend();
            User::where('id', $IdSet)->update([
                'st_user'  => 'Y',
                // 'password' => Hash::make($this->passwordGenerate),
                'roles'    => 5
            ]);

            $user = (object) ['nama' => $this->nama, 'email' => $this->email, 'status' => 'Y', 'passGenerate' => $this->passwordGenerate];
            Mail::to($user->email)->send(new AktivasiAkun($user));

        }elseif($DataID->st_user == 'Y') {
            $this->successBatal();
            User::where('id', $IdSet)->update([
                'st_user'  => 'N'
                // 'roles'    => 4
            ]);

            $user = (object) ['nama' => $this->nama, 'email' => $this->email, 'status' => 'N'];
            Mail::to($user->email)->send(new BatalAktivasiAkun($user));

        }
        $this->verifikasiAkun($IdSet);
    }

    public function verifikasiAkun($id)
    {
        $this->progressBar = 'N';

        $huruf_kecil = 'abcdefghijklmnopqrstuvwxyz';
        $angka       = '0123456789';
        $huruf_besar = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $simbol      = '!@#$%^&*()';

        $pass_huruf_kecil1   = collect(str_split($huruf_kecil))->random(2)->implode('');
        $pass_angka          = collect(str_split($angka))->random(2)->implode('');
        $pass_huruf_besar    = collect(str_split($huruf_besar))->random(2)->implode('');
        $pass_simbol1        = collect(str_split($simbol))->random(1)->implode('');
        $pass_huruf_kecil2   = collect(str_split($huruf_kecil))->random(2)->implode('');
        $pass_simbol2        = collect(str_split($simbol))->random(1)->implode('');
        $this->passwordGenerate = $pass_huruf_kecil1 . $pass_angka . $pass_huruf_besar . $pass_simbol1 . $pass_huruf_kecil2 . $pass_simbol2;

        $Data = PenggunaEksternalModels::select(
                    'users.id',
                    'users.user_name',
                    'users.email',
                    'users.roles',
                    'users.st_user',
                    'role_afs.id as role_id',
                    'role_afs.role',
                    'pengguna_eksternal_afs.id as eksternal_id',
                    'pengguna_eksternal_afs.nik',
                    'pengguna_eksternal_afs.nama',
                    'pengguna_eksternal_afs.alamat',
                    'pengguna_eksternal_afs.notelp'
                )
            ->join('users', 'users.id', '=', 'pengguna_eksternal_afs.id')
            ->join('role_afs', 'users.roles', '=', 'role_afs.id')
            ->first();

        $this->idView   = $Data->id;
        $this->username = $this->decryptData($Data->user_name);
        $this->nama     = $this->decryptData($Data->nama);
        $this->nik      = $this->decryptData($Data->nik);
        $this->alamat   = $this->decryptData($Data->alamat);
        $this->telp     = $this->decryptData($Data->notelp);
        $this->email    = $Data->email;
        $this->status   = $Data->st_user;

        $getRole = RoleModels::where('id', $Data->roles)->first();
        $this->role     = $getRole->role . '(' . $getRole->deskripsi . ')';

        $this->dispatch('ShowModalUser');
    }

    public function HideModalUser() {
        $this->dispatch( 'CloseModalUser' );
    }

    public function successSave() {
        $this->dispatch('msgSuksesSimpan');
    }

    public function successSend() {
        $this->dispatch('msgSuksesSend');
    }

    public function successBatal() {
        $this->dispatch('msgSuksesBatal');
    }

    public function successHapusAkun() {
        $this->dispatch('msgSuksesHapus');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function resetPassword($id) {
        $this->reset('password');

        $DataReset = User::where('id', $id)->first();
        $this->IdUser = $id;
        $this->usernameReset = $this->decryptData($DataReset->user_name);
        $this->dispatch( 'ShowModalPassword' );
    }

    public function HideModalPassword() {
        $this->resetValidation();
        $this->dispatch( 'CloseModalPassword' );
    }

    public function generatePassword()
    {
        // $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        // $passGenerate = collect(str_split($characters))
        //             ->random(8)
        //             ->implode('');
        $huruf_kecil = 'abcdefghijklmnopqrstuvwxyz';
        $angka       = '0123456789';
        $huruf_besar = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $simbol      = '!@#$%^&*()';

        $pass_huruf_kecil1    = collect(str_split($huruf_kecil))->random(2)->implode('');
        $pass_angka           = collect(str_split($angka))->random(2)->implode('');
        $pass_huruf_besar     = collect(str_split($huruf_besar))->random(2)->implode('');
        $pass_simbol1         = collect(str_split($simbol))->random(1)->implode('');
        $pass_huruf_kecil2    = collect(str_split($huruf_kecil))->random(2)->implode('');
        $pass_simbol2         = collect(str_split($simbol))->random(1)->implode('');
        $this->password       = $pass_huruf_kecil1 . $pass_angka . $pass_huruf_besar . $pass_simbol1 . $pass_huruf_kecil2 . $pass_simbol2;
    }

    public function SaveResetPassword() {
        $this->validate( [
            'password' => [ 'required', 'string', Password::min( 8 )
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols()
            ->uncompromised() ]
        ],
        [
            'password.required'     => 'Password Belum Diisi',
            'password.mixed'        => 'Password setidaknya mengandung satu huruf besar, satu huruf kecil, satu symbol, satu angka',
            'password.min'          => 'Panjang Password Min.8',
            'password.confirmed'    => 'Password Konfirmasi tidak sesuai',
            'password.uncompromised'=> 'Password Sudah Sering Digunakan, Mohon Diganti Demi Keamanan Akun Anda',
        ] );

        try {
            User::where('id', $this->IdUser)->update([
                'password' => Hash::make($this->password)
            ]);
            $this->successSave();
        } catch ( \Throwable $th ) {
            $this->error();
        }
    }

    public function ConfirmDelete($id)
    {
        $Data = User::where('id', $id)->first();
        $this->dispatch('msgHapus', ['id' => $Data->id, 'username' => ucwords(strtolower($this->decryptData($Data->user_name)))]);
    }

    public function HapusData($id)
    {
        try {

            $getID = $id;
            $DataID = User::where('id', $getID)->first();

            $ID           = $DataID->id;
            $get_username = $this->decryptData($DataID->username);
            $get_nama     = $this->decryptData($DataID->name);
            $get_email    = $DataID->email;
            $get_status   = $DataID->st_user;

            User::where('id', $id)->update([
                    'st_user' => 'N'
                ]);

            $user = (object) ['nama' => $get_nama, 'email' => $get_email, 'status' => 'N'];
            Mail::to($user->email)->send(new HapusAkun($user));
            $this->successHapusAkun();
            // User::where('id', $id)->delete();

            // if($get_status == 'Y') {
            //     User::where('id', $id)->update([
            //         'st_user' => 'N'
            //     ]);

            //     $user = (object) ['nama' => $get_nama, 'email' => $get_email, 'status' => 'N'];
            //     Mail::to($user->email)->send(new HapusAkun($user));
            //     $this->successBatal();
            //     User::where('id', $id)->delete();
            // }else{
            //     User::where('id', $id)->delete();
            //     $this->successSave();
            // }

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function render()
    {
        $find = '%' . $this->search . '%';
        if(Auth::user()->roles == 1 || Auth::user()->roles == 2) {
            $dataUsers = PenggunaEksternalModels::select(
                'users.id',
                'users.user_name',
                'users.email',
                'users.name',
                'users.roles',
                'users.st_user',
                'users.deleted_at',
                'role_afs.id as role_id',
                'role_afs.role',
                'pengguna_eksternal_afs.id as eksternal_id',
                'pengguna_eksternal_afs.nik',
                'pengguna_eksternal_afs.nama',
                'pengguna_eksternal_afs.alamat',
                'pengguna_eksternal_afs.notelp'
            )
                ->join('users', 'users.id', '=', 'pengguna_eksternal_afs.id')
                ->join('role_afs', 'users.roles', '=', 'role_afs.id')
                ->orWhere('users.roles', 4)
                ->orWhere('users.roles', 5)
                ->search($find)
                ->orderBy($this->sortBy, $this->sortDir)
                ->orderBy('name', 'ASC')
                ->paginate($this->PerPage);

                $dataUsers->getCollection()->transform(function ($data) {
                    $data->decrypted_nip        = $this->decryptData($data->nip);
                    $data->decrypted_nama       = $this->decryptData($data->nama);
                    $data->decrypted_username   = $this->decryptData($data->user_name);
                return $data;
                });

            return view('livewire.services.akun.akun-eksternal', compact('dataUsers'))->layout('layouts.services.app');
        }
    }
}
