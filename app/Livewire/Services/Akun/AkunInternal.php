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
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Helpers\EncryptionTrait;

use Carbon\Carbon;

use App\Models\User;
use App\Models\Services\RoleModels;
use App\Models\Services\InstansiModels;
use App\Models\Services\GolonganPangkatModels;
use App\Models\Services\PegawaiModels;

class AkunInternal extends Component
{
    use WithPagination, WithoutUrlPagination, EncryptionTrait;

    public $username, $password, $password_confirmation, $name, $email;
    public $usernameEdit, $passwordEdit, $nameEdit, $emailEdit, $emailOldEdit;
    public $password_reset;
    public $usernameReset;
    public $golongan, $pangkat, $nip_nik, $jabatan, $cek;
    public $golonganEdit, $pangkatEdit, $nip_nikEdit, $jabatanEdit, $cekEdit;
    public $gelar_depan, $gelar_belakang, $gelar_depanEdit, $gelar_belakangEdit;
    public $instansi, $roles;
    public $instansiEdit, $rolesEdit;
    public $iterEditInstansi = 0;
    public $idEdit, $IdUser;
    public $getRoless       = [];
    public $getInstansis    = [];
    public $getPangkats     = [];
    public $lowerSearch;
    public $telp, $telp_e;

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'golongan';

    #[Url(history:true)]
    public $sortDir = 'DESC';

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
        $this->sortDir = 'DESC';
    }

    public function mount()
    {
        if(Auth::user()->roles == 1) {
            $this->getRoless = RoleModels::where('id', '!=', 1)->orderBy('id', 'ASC')->get();
        } else {
            $this->getRoless = RoleModels::where('id', '!=', 1)->where('id', '!=', 2)->orderBy('id', 'ASC')->get();
        }

        if(Auth::user()->roles == 1) {
             $this->getInstansis = InstansiModels::orderBy('instansi', 'ASC')->get();
        }else{
            // $getIntansi         = PegawaiModels::where('id', Auth::user()->id)->first();
            // $this->getInstansis = InstansiModels::where('id', $getIntansi->fk_id_instansi)->orderBy('instansi', 'ASC')->get();
        }

        // $this->getPangkats  = GolonganPangkatModels::orderBy('golongan', 'ASC')->get();
    }

    public function updatedGolongan($id)
    {
        // $getGol = GolonganPangkatModels::where('id', $id)->first();
        // if(!empty($getGol)) {
        //     $this->pangkat = $getGol->pangkat;
        // } else {
        //     $this->reset('pangkat');
        // }
    }

    public function updatedGolonganEdit($id)
    {
        // $getGol = GolonganPangkatModels::where('id', $id)->first();
        // if(!empty($getGol)) {
        //     $this->pangkatEdit = $getGol->pangkat;
        // } else {
        //     $this->reset('pangkatEdit');
        // }
    }

    public function updatedCek()
    {
        if($this->cek == true) {
            $this->username = $this->nip_nik;
        }
    }

    public function SaveAkun()
    {
        $this->validate([
            'username' => ['required','string', 'min:8', 'max:20', Rule::unique(User::class)],
            'password' => ['required', 'string', 'confirmed', Password::min(8)
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols()
            ->uncompromised()],
            'password_confirmation' => 'required',
            'name'       => 'required',
            'email'      => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'telp'       => 'required',
            'roles'      => 'required',
            'instansi'   => 'required',
            'nip_nik'    => 'required|string|min:16|max:18',
            // 'golongan'   => 'required',
            // 'pangkat'    => 'required'
            // 'jabatan'    => 'required'
        ],
        [
           'username.required'      => 'Username Belum Diisi',
           'username.min'           => 'Username minimal 8 karakter & maksimal 20 karakter',
           'username.max'           => 'Username minimal 8 karakter & maksimal 20 karakter',
           'username.unique'        => 'Username sudah ada/terpakai',
           'password.required'      => 'Password Belum Diisi',
           'password.mixed'         => 'Password setidaknya mengandung satu huruf besar, satu huruf kecil, satu symbol, satu angka',
           'password.min'           => 'Panjang Password Min.8',
           'password.confirmed'     => 'Password Konfirmasi tidak sesuai',
           'password.uncompromised' => 'Password Sudah Sering Digunakan, Mohon Diganti Demi Keamanan Akun Anda',
           'password_confirmation.required' => 'Password Konfirmasi Belum Diisi',
           'name.required'      => 'Nama Belum Diisi',
           'email.required'     => 'email Belum Diisi',
           'email.email'        => 'Format email tidak sesuai',
           'email.max'          => 'Panjang Maksimal email 255',
           'email.unique'       => 'email sudah ada/terpakai',
           'telp.required'      => 'Telp Belum Diisi',
           'roles.required'     => 'Roles Belum Diisi',
           'instansi.required'  => 'Perangkat Daerah Belum Diisi',
           'nip_nik.required'   => 'NIP/NIK Belum Diisi',
           'nip_nik.min'        => 'NIP/NIK Minimal 16 atau 18 Digit',
           'nip_nik.max'        => 'NIP/NIK Minimal 16 atau 18 Digit',
        //    'golongan.required'  => 'Golongan Belum Diisi',
        //    'pangkat.required'   => 'Pangkat Belum Diisi'
        //    'jabatan.required'   => 'Jabatan Belum Diisi'
        ]);

        try {

            $cekHash     = hash('sha256', $this->username);
            $usernameCek = User::where('username', $cekHash)->first();

            if(!empty($usernameCek)) {
                $this->cekUsername();
                return;
            } else {
                $getUuid = Str::uuid()->toString();
                User::create([
                    'id'                => $getUuid,
                    'username'          => hash('sha256', $this->username),
                    'user_name'         => $this->encryptData($this->username),
                    'password'          => Hash::make($this->password),
                    'name'              => $this->encryptData($this->name),
                    'email'             => $this->email,
                    'roles'             => $this->roles,
                    'email_verified_at' => Carbon::now(),
                    'st_user'           => 'Y'
                ]);
                // PegawaiModels::create([
                //     'id'                => $getUuid,
                //     'nip'               => $this->encryptData($this->nip_nik),
                //     'nama'              => $this->encryptData($this->name),
                //     'gelar_depan'       => $this->gelar_depan,
                //     'gelar_belakang'    => $this->gelar_belakang,
                //     'fk_id_pangkat'     => $this->golongan,
                //     'jabatan'           => $this->encryptData($this->jabatan),
                //     'telp'              => $this->encryptData($this->telp),
                //     'fk_id_instansi'    => $this->instansi,
                //     'user_input'        => Auth::user()->id
                // ]);

                $this->successSave();
                $this->dispatch('reset-select2');
                $this->reset('cek');
                $this->clearFormSaveAkun();
            }
        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function cekUsername()
    {
        $this->dispatch( 'msgCekUser', ['cekUser' => $this->username]);
    }

    public function ViewEditUser( $id )
    {
        $this->resetvalidation();

        $Data = User::where('id', $id)->first();
        $this->idEdit       = $Data->id;
        $this->usernameEdit = $this->decryptData($Data->user_name);
        // $this->usernameEdit = ucwords(strtolower($this->decryptData($Data->user_name)));
        $this->nameEdit     = $this->decryptData($Data->name);
        $this->emailEdit    = $Data->email;
        $this->emailOldEdit = $Data->email;
        $this->rolesEdit    = $Data->roles;

        // $getGol = PegawaiModels::where('id',  $this->idEdit)->first();
        // $this->jabatanEdit          = $this->decryptData($getGol->jabatan);
        // $this->nip_nikEdit          = $this->decryptData($getGol->nip);
        // $this->gelar_depanEdit      = $getGol->gelar_depan;
        // $this->gelar_belakangEdit   = $getGol->gelar_belakang;
        // $this->instansiEdit         = $getGol->fk_id_instansi;
        // $this->telp_e               = $this->decryptData($getGol->telp);

        // $getPang = GolonganPangkatModels::where('id',  $getGol->fk_id_pangkat)->first();
        if($getPang != null) {
            $this->golonganEdit = $getPang->id;
            $this->pangkatEdit  = $getPang->pangkat;
        }
        $this->dispatch('ShowModalEditUser');
    }

    public function HideModalEditUser() {
        $this->dispatch( 'CloseModalEditUser' );
    }

    public function EditUser() {
        if($this->emailOldEdit == $this->emailEdit) {
            $rules = ([
                'nameEdit'      => 'required',
                'emailEdit'     => ['required', 'string', 'email', 'max:255'],
                // 'emailEdit'     => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
                'telp_e'        => 'required',
                'rolesEdit'     => 'required',
                'instansiEdit'  => 'required',
                'nip_nikEdit'   => 'required|string|min:16|max:18',
                // 'golonganEdit'  => 'required',
                // 'pangkatEdit'   => 'required'
                // 'jabatanEdit'   => 'required'
            ]);

            $messages = ([
            'nameEdit.required'      => 'Nama Belum Diisi',
            'emailEdit.required'     => 'email Belum Diisi',
            'emailEdit.email'        => 'Format email tidak sesuai',
            'email.max'              => 'Panjang Maksimal email 255',
            // 'emailEdit.unique'       => 'email sudah ada/terpakai',
            'telp_e.required'        => 'Telp Belum Diisi',
            'rolesEdit.required'     => 'Roles Belum Diisi',
            'instansiEdit.required'  => 'Perangkat Daerah Belum Diisi',
            'nip_nikEdit.required'   => 'NIP Belum Diisi',
            'nip_nikEdit.min'        => 'NIP/NIK Minimal 16 atau 18 Digit',
            'nip_nikEdit.max'        => 'NIP/NIK Minimal 16 atau 18 Digit',
            //    'golonganEdit.required'  => 'Golongan Belum Diisi',
            //    'pangkatEdit.required'   => 'Pangkat Belum Diisi'
            //    'jabatanEdit.required'   => 'Jabatan Belum Diisi'
            ]);
            $this->validate($rules, $messages);
        }else{
            $rules = ([
                'nameEdit'      => 'required',
                // 'emailEdit'     => ['required', 'string', 'email', 'max:255'],
                'emailEdit'     => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
                'telp_e'        => 'required',
                'rolesEdit'     => 'required',
                'instansiEdit'  => 'required',
                'nip_nikEdit'   => 'required|string|min:16|max:18',
                // 'golonganEdit'  => 'required',
                // 'pangkatEdit'   => 'required'
                // 'jabatanEdit'   => 'required'
            ]);

            $messages = ([
            'nameEdit.required'      => 'Nama Belum Diisi',
            'emailEdit.required'     => 'email Belum Diisi',
            'emailEdit.email'        => 'Format email tidak sesuai',
            'email.max'              => 'Panjang Maksimal email 255',
            'emailEdit.unique'       => 'email sudah ada/terpakai',
            'telp_e.required'        => 'Telp Belum Diisi',
            'rolesEdit.required'     => 'Roles Belum Diisi',
            'instansiEdit.required'  => 'Perangkat Daerah Belum Diisi',
            'nip_nikEdit.required'   => 'NIP Belum Diisi',
            'nip_nikEdit.min'        => 'NIP/NIK Minimal 16 atau 18 Digit',
            'nip_nikEdit.max'        => 'NIP/NIK Minimal 16 atau 18 Digit',
            //    'golonganEdit.required'  => 'Golongan Belum Diisi',
            //    'pangkatEdit.required'   => 'Pangkat Belum Diisi'
            //    'jabatanEdit.required'   => 'Jabatan Belum Diisi'
            ]);
            $this->validate($rules, $messages);
        }

        try {
            // Cek User unik manual tanpa melewati Rule::unique
            if($this->emailOldEdit == $this->emailEdit) {
                User::find($this->idEdit)->update([
                    // 'username'       => $this->usernameEdit,
                    'name'              => $this->encryptData($this->nameEdit),
                    'roles'             => $this->rolesEdit
                ]);

                PegawaiModels::find($this->idEdit)->update([
                    'nip'               => $this->encryptData($this->nip_nikEdit),
                    'nama'              => $this->encryptData($this->nameEdit),
                    'gelar_depan'       => $this->gelar_depanEdit,
                    'gelar_belakang'    => $this->gelar_belakangEdit,
                    'fk_id_pangkat'     => $this->golonganEdit,
                    'jabatan'           => $this->encryptData($this->jabatanEdit),
                    'telp'              => $this->encryptData($this->telp_e),
                    'fk_id_instansi'    => $this->instansiEdit,
                    'user_input'        => Auth::user()->id
                ]);

                $this->successSave();
            }else{
                $cekMail = User::where('email', $this->emailEdit )->first();
                if(!empty($cekMail)) {
                    $this->cekEmail();
                }else{
                    User::find($this->idEdit)->update([
                        // 'username'       => $this->usernameEdit,
                        'name'              => $this->encryptData(strtolower($this->nameEdit)),
                        'email'             => $this->emailEdit,
                        'roles'             => $this->rolesEdit
                    ]);

                    PegawaiModels::find($this->idEdit)->update([
                        'nip'               => $this->encryptData(strtolower($this->nip_nikEdit)),
                        'nama'              => $this->encryptData(strtolower($this->nameEdit)),
                        'gelar_depan'       => $this->gelar_depanEdit,
                        'gelar_belakang'    => $this->gelar_belakangEdit,
                        'fk_id_pangkat'     => $this->golonganEdit,
                        'jabatan'           => $this->encryptData(strtolower($this->jabatanEdit)),
                        'telp'              => $this->encryptData($this->telp_e),
                        'fk_id_instansi'    => $this->instansiEdit,
                        'user_input'        => Auth::user()->id
                    ]);
                    $this->successSave();
                }
            }
        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function ConfirmDelete($id) {
        $Data = User::where('id', $id)->first();
        $this->dispatch('msgHapus', ['id' => $Data->id, 'username' => ucwords(strtolower($this->decryptData($Data->user_name)))]);
    }

    public function HapusData($id) {
        try {
            User::where('id', $id)->delete();
            PegawaiModels::where('id', $id)->delete();
            $this->successSave();

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function successSave() {
        $this->dispatch('msgSuksesSimpan');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function cekEmail() {
        $this->dispatch( 'msgEmail', ['mailEdit' => $this->emailEdit]);
    }

    public function clearFormSaveAkun()
    {
        $this->reset( 'username' );
        $this->reset( 'password' );
        $this->reset( 'password_confirmation' );
        $this->reset( 'name' );
        $this->reset( 'email' );
        $this->reset( 'nip_nik' );
        $this->reset( 'pangkat' );
        $this->reset( 'jabatan' );
        $this->reset( 'gelar_depan' );
        $this->reset( 'gelar_belakang' );
        $this->resetvalidation();
    }

    public function clearFormEdit()
    {
        $this->reset( 'instansiEdit' );
        $this->reset( 'nameEdit' );
        $this->reset( 'emailEdit' );
        $this->reset( 'rolesEdit' );
        $this->reset( 'nip_nikEdit' );
        $this->reset( 'pangkatEdit' );
        $this->reset( 'jabatanEdit' );
        $this->reset( 'gelar_depanEdit' );
        $this->reset( 'gelar_belakangEdit' );
        $this->resetvalidation();
    }

    public function confirmAktif($id)
    {
        $DataID = User::where('id', $id)->first();
        if($DataID->st_user == 'N') {
            $this->dispatch('msgAktif', ['id' => $DataID->id, 'username'=> $this->decryptData($DataID->user_name)]);
        }elseif($DataID->st_user == 'Y'){
            $this->dispatch('msgNoAktif', ['id' => $DataID->id, 'username'=> $this->decryptData($DataID->user_name)]);
        }
    }
    public function AktifkanUser($id)
    {
        $this->IdSet = $id;

        $DataID = User::where('id', $id)->first();
        if($DataID->st_user == 'N') {
            User::where('id', $this->IdSet)->update([
                'st_user'  => 'Y'
            ]);
            $this->successSave();
        }elseif($DataID->st_user == 'Y'){
            User::where('id', $this->IdSet)->update([
                'st_user'  => 'N'
            ]);
            $this->successSave();
        }
    }

    public function resetPassword($id)
    {
        $this->reset('password_reset');

        $DataReset = User::where('id', $id)->first();
        $this->IdUser = $id;
        $this->usernameReset = $this->decryptData($DataReset->user_name);
        // $this->usernameReset = $DataReset->username;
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
        $this->password_reset = $pass_huruf_kecil1 . $pass_angka . $pass_huruf_besar . $pass_simbol1 . $pass_huruf_kecil2 . $pass_simbol2;
    }

    public function SaveResetPassword() {
        $this->validate( [
            'password_reset' => [
                                'required',
                                'string',
                                'min:8',
                                'regex:/[a-z]/',
                                'regex:/[A-Z]/',
                                'regex:/[0-9]/',
                                'regex:/[!@#$%^&*()]/'
                            ]
        ],
        [
            'password_reset.required'  => 'Password Belum Diisi',
            'password_reset.string'    => 'Password Harus Berupa Teks',
            'password_reset.regex'     => 'Password setidaknya mengandung satu huruf besar, satu huruf kecil, satu symbol, dan satu angka',
            'password_reset.min'       => 'Panjang Password Minimal 8'
        ] );

        try {
            User::where('id', $this->IdUser)->update([
                'password' => Hash::make($this->password_reset)
            ]);
            $this->successSave();
        } catch ( \Throwable $th ) {
            $this->error();
        }
    }

    public function updatedSearch()
    {
        $this->lowerSearch = strtolower($this->search);
    }

    public function render()
    {
        $find = '%' . $this->lowerSearch . '%';
        if(Auth::user()->roles == 1) {
            $dataUsers = User::select(
                    'users.id',
                    'users.user_name',
                    'users.email',
                    'users.roles',
                    'users.st_user',
                    'pegawai.nip',
                    'pegawai.nama',
                    'pegawai.gelar_depan',
                    'pegawai.gelar_belakang',
                    'pegawai.jabatan',
                    'pegawai.telp',
                    'pegawai.fk_id_pangkat',
                    'pegawai.fk_id_instansi',
                    'pegawai.user_input',
                    'role_afs.role',
                    'golongan_pangkat.golongan',
                    'golongan_pangkat.pangkat',
                    'instansi_afs.instansi'
                )
                ->leftJoin('pegawai', 'users.id', '=', 'pegawai.id')
                ->join('role_afs', 'users.roles', '=', 'role_afs.id')
                ->leftJoin('golongan_pangkat', 'pegawai.fk_id_pangkat', '=', 'golongan_pangkat.id')
                ->leftJoin('instansi_afs', 'pegawai.fk_id_instansi', '=', 'instansi_afs.id')
                ->whereNotIn('users.roles', [1, 4, 5])
                ->search($find)
                ->orderBy($this->sortBy, $this->sortDir)
                ->orderBy('pegawai.nip', 'ASC')
                ->paginate($this->PerPage);

                $dataUsers->getCollection()->transform(function ($data) {
                    $data->decrypted_nip        = $this->decryptData($data->nip);
                    $data->decrypted_nama       = $this->decryptData($data->nama);
                    $data->decrypted_jabatan    = $this->decryptData($data->jabatan);
                    $data->decrypted_username   = $this->decryptData($data->user_name);
                    $data->decrypted_telp       = $this->decryptData($data->telp);
                return $data;
                });

            return view('livewire.services.akun.akun-internal', compact('dataUsers'))->layout('layouts.services.app');

        }elseif(Auth::user()->roles == 2) {

            $getIdUser  = PegawaiModels::where('id', Auth::user()->id)->first();
            $dataUsers = User::select(
               'users.id',
                    'users.user_name',
                    'users.email',
                    'users.roles',
                    'users.st_user',
                    'pegawai.nip',
                    'pegawai.nama',
                    'pegawai.gelar_depan',
                    'pegawai.gelar_belakang',
                    'pegawai.jabatan',
                    'pegawai.telp',
                    'pegawai.fk_id_pangkat',
                    'pegawai.fk_id_instansi',
                    'pegawai.user_input',
                    'role_afs.role',
                    'golongan_pangkat.golongan',
                    'golongan_pangkat.pangkat',
                    'instansi_afs.instansi'
                )
                ->leftJoin('pegawai', 'users.id', '=', 'pegawai.id')
                ->join('role_afs', 'users.roles', '=', 'role_afs.id')
                ->leftJoin('golongan_pangkat', 'pegawai.fk_id_pangkat', '=', 'golongan_pangkat.id')
                ->leftJoin('instansi_afs', 'pegawai.fk_id_instansi', '=', 'instansi_afs.id')
                ->whereNotIn('users.roles', [1, 2, 4, 5])
                ->where('pegawai.fk_id_instansi', $getIdUser->fk_id_instansi)
                ->search($find)
                ->orderBy($this->sortBy, $this->sortDir)
                ->paginate($this->PerPage);

                $dataUsers->getCollection()->transform(function ($data) {
                    $data->decrypted_nip        = $this->decryptData($data->nip);
                    $data->decrypted_nama       = $this->decryptData($data->nama);
                    $data->decrypted_jabatan    = $this->decryptData($data->jabatan);
                    $data->decrypted_username   = $this->decryptData($data->user_name);
                    $data->decrypted_telp       = $this->decryptData($data->telp);
                return $data;
                });

            return view('livewire.services.akun.akun-internal', compact('dataUsers'))->layout('layouts.services.app');
        }
    }
}
