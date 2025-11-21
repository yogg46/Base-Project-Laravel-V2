<div>
    @push('style')
    <style>
        .bg-header-table {
            background-image: linear-gradient(180deg,  #4c8bbf, #0c5896);
        }
        .font-header-table {
            color: white;
            text-align: left;
            vertical-align: center;
        }
    </style>
    @endpush

    <div class="pagetitle">
        <h1>Data Master</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Akun Internal</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Form Akun Internal</h5>
                    <p>
                    <form class="form-horizontal" method="post" wire:submit.prevent="SaveAkun">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="row mb-3">
                                    <label for="instansi" class="col-sm-3 col-form-label">Perangkat Daerah
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-9">
                                        <div wire:ignore>
                                            <select name="instansi" id="instansi" wire:model="instansi" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih ---</option>
                                                @foreach ($getInstansis as $getInstansi)
                                                    <option value="{{ $getInstansi->id }}">{{ $getInstansi->instansi }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('instansi')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="nip_nik" class="col-sm-3 col-form-label">NIP/NIK <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="nip_nik" id="nip_nik" wire:model="nip_nik" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                        @error('nip_nik')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="name" class="col-sm-3 col-form-label">Nama <span
                                            style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="text" name="name" id="name" wire:model="name" class="form-control" autocomplete="off">
                                        @error('name')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                        <span style="color: #291af1; font-size:12px">Nama Tanpa Gelar</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="gelar_depan" class="col-sm-3 col-form-label">Gelar Depan</label>
                                    <div class="col-sm-3">
                                        <input type="text" name="gelar_depan" id="gelar_depan" wire:model="gelar_depan" class="form-control" autocomplete="off">
                                        @error('gelar_depan')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <label for="gelar_belakang" class="col-sm-3 col-form-label">Gelar Belakang</label>
                                    <div class="col-sm-3">
                                        <input type="text" name="gelar_belakang" id="gelar_belakang" wire:model="gelar_belakang" class="form-control" autocomplete="off">
                                        @error('gelar_belakang')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="golongan" class="col-sm-3 col-form-label">Golongan
                                        {{-- <span style="color: red">*</span> --}}
                                    </label>
                                    <div class="col-sm-9">
                                        <div wire:ignore>
                                            <select name="golongan" id="golongan" wire:model.live="golongan" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Golongan ---</option>
                                                @foreach ($getPangkats as $resPang)
                                                    <option value="{{ $resPang->id }}">{{ $resPang->golongan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('golongan')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="pangkat" class="col-sm-3 col-form-label">Pangkat
                                        {{-- <span style="color: red">*</span> --}}
                                    </label>
                                    <div class="col-sm-9">
                                        <input type="text" name="pangkat" id="pangkat" wire:model="pangkat" class="form-control" autocomplete="off" readonly>
                                        @error('pangkat')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="jabatan" class="col-sm-3 col-form-label">Jabatan</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="jabatan" id="jabatan" wire:model="jabatan" class="form-control" autocomplete="off">
                                        @error('jabatan')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="row mb-3">
                                    <div class="col-sm-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" wire:model.live="cek" name="cek" id="cek"  @if ($cek) checked @endif>
                                            <label class="form-check-label" for="cek">Isi Username Sesuai NIP/NIK</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="username" class="col-sm-4 col-form-label">Username
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" name="username" id="username" wire:model="username" class="form-control" autocomplete="off" {{ $cek == true ? 'readonly' : '' }} >
                                        @error('username')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                        <span style="color: #291af1; font-size:12px">Gunakan NIP/NIK</span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="password" class="col-sm-4 col-form-label">Password
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <div wire:ignore>
                                            <div class="input-group">
                                                <input type="password" name="password" id="password" wire:model="password" class="form-control" autocomplete="off">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" onclick="password_show_hide();">
                                                        <i class="bi-eye" id="show_eye"></i>
                                                        <i class="bi-eye-slash d-none" id="hide_eye"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        @error('password')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="password_confirmation" class="col-sm-4 col-form-label">Konfirmasi Password
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <div wire:ignore>
                                            <div class="input-group">
                                                <input type="password" name="password_confirmation" id="password_confirmation" wire:model="password_confirmation" class="form-control" autocomplete="off">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" onclick="password_show_hide_confirm();">
                                                        <i class="bi-eye" id="show_eye_x"></i>
                                                        <i class="bi-eye-slash d-none" id="hide_eye_x"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        @error('password_confirmation')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="email" class="col-sm-4 col-form-label">email
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="email" name="email" id="email" wire:model="email" class="form-control" autocomplete="off">
                                        @error('email')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                 <div class="row mb-3">
                                    <label for="telp" class="col-sm-4 col-form-label">Telp
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" name="telp" id="telp" wire:model="telp" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                        @error('telp')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="roles" class="col-sm-4 col-form-label">Roles
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <div wire:ignore>
                                            <select name="roles" id="roles" wire:model="roles" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Roles ---</option>
                                                @foreach ($getRoless as $getRoles)
                                                    <option value="{{ $getRoles->id }}">{{ $getRoles->role }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('roles')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="footer">
                            <div wire:loading.remove wire:target="SaveAkun">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i>&nbsp;Simpan
                                </button>
                            </div>
                            <div wire:loading wire:target="SaveAkun">
                                <button type="button" class="btn btn-success" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="footer">
                        <div class="card-title card-header row mb-3" style="font-size: 14px">
                            <div class="col-md-4 d-flex justify-content-start">
                                <div style="padding-right: 10px; padding-top: 5px">Show</div>
                                    <span Style="float:right">
                                        <select id="PerPage" name="PerPage" wire:model.live="PerPage"
                                            class="form-select form-select-sm mb-2">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </span>
                                <div style="padding-left: 10px; padding-top: 5px">entries</div>
                            </div>

                            <div class="col-md-8 d-flex justify-content-end">
                                <div style="padding-right: 20px; padding-top: 7px">Cari</div>
                                <div class="col-sm-5">
                                    <input type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Nama/Jabatan/e-Mail/Perangkat Daerah/Role" autocomplete="off" style="font-size: 14px; color:#012970">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive text-wrap">
                            <table class="table table-striped table-bordered responsive" style="vertical-align:middle !important">
                                <thead>
                                    <tr class="bg-header-table font-header-table" style="text-align: center; vertical-align:middle !important">
                                        <th scope="col" class="px-4 py-3">Aksi</th>
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'st_user',
                                            'displayName' => 'Status'
                                        ])
                                        <th scope="col" class="px-4 py-3">No</th>
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'nip',
                                            'displayName' => 'NIP'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'name',
                                            'displayName' => 'Nama'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'pangkat',
                                            'displayName' => 'Pangkat / Golongan'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'telp',
                                            'displayName' => 'Telp'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'jabatan',
                                            'displayName' => 'Jabatan'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'instansi',
                                            'displayName' => 'Perangkat Daerah'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'username',
                                            'displayName' => 'Username'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'email',
                                            'displayName' => 'e-Mail'
                                        ])
                                        @include('livewire.services.akun.table-th-internal', [
                                            'name' => 'role',
                                            'displayName' => 'Role'
                                        ])

                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $number = 1;
                                    @endphp

                                    @forelse ($dataUsers as $data)
                                    <tr>
                                        <td class="text-nowrap" style="text-align: center">
                                            <button wire:click="ViewEditUser('{{ $data->id }}')" wire:target="ViewEditUser('{{ $data->id }}')" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Edit">
                                                <i class="bi bi-pencil-fill"></i>
                                            </button>
                                            <div wire:loading wire:target="ViewEditUser('{{ $data->id }}')">
                                                <button class="btn btn-outline-primary btn-sm mb-1" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                        aria-hidden="true"></span>
                                                    <span class="visually-hidden">Loading...</span>
                                                </button>
                                            </div>

                                            <button wire:click="resetPassword('{{ $data->id }}')" wire:target="resetPassword('{{ $data->id }}')" wire:loading.remove type="button" class="btn btn-outline-dark btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Reset Password">
                                                <i class="bi bi-bootstrap-reboot"></i>
                                            </button>
                                            <div wire:loading wire:target="resetPassword('{{ $data->id }}')">
                                                <button class="btn btn-outline-dark btn-sm mb-1" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                        aria-hidden="true"></span>
                                                    <span class="visually-hidden">Loading...</span>
                                                </button>
                                            </div>


                                            <button wire:click="ConfirmDelete('{{ $data->id }}')" wire:target="ConfirmDelete('{{ $data->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Delete">
                                                <i class="bi bi-eraser-fill"></i>
                                            </button>
                                            <div wire:loading wire:target="ConfirmDelete('{{ $data->id }}')">
                                                <button class="btn btn-outline-danger btn-sm mb-1" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                        aria-hidden="true"></span>
                                                    <span class="visually-hidden">Loading...</span>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-nowrap" style="text-align: center">
                                            @if($data->st_user == 'Y')
                                                <button wire:click="confirmAktif('{{ $data->id }}')" wire:target="confirmAktif('{{ $data->id }}')" wire:loading.remove type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Set Tidak Aktif">
                                                   Y
                                                </button>
                                                <div wire:loading wire:target="confirmAktif('{{ $data->id }}')">
                                                    <button class="btn btn-outline-success btn-sm" type="button" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true">
                                                        </span>
                                                        <span class="visually-hidden">Loading...</span>
                                                    </button>
                                                </div>
                                                {{-- <span>Aktif</span> --}}
                                            @elseif($data->st_user == 'N')
                                                <button wire:click="confirmAktif('{{ $data->id }}')" wire:target="confirmAktif('{{ $data->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Set Aktif">
                                                    N
                                                </button>
                                                <div wire:loading wire:target="confirmAktif('{{ $data->id }}')">
                                                    <button class="btn btn-outline-danger btn-sm" type="button" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true">
                                                        </span>
                                                        <span class="visually-hidden">Loading...</span>
                                                    </button>
                                                </div>
                                                {{-- <span> Tidak Aktif</span> --}}
                                            @endif
                                        </td>
                                        <td>{{ $number }}</td>
                                        <td>{{ $data->decrypted_nip }}</td>
                                        <td class="text-nowrap">{{ $data->gelar_depan == null ? '' : $data->gelar_depan . '. ' }} {{ $data->decrypted_nama }} {{ $data->gelar_belakang == null ? '' : ', ' . $data->gelar_belakang }}</td>
                                        <td class="text-nowrap text-center">{{ $data->pangkat ? $data->pangkat : '-'  }} / {{ $data->golongan ? $data->golongan : '-' }}</td>
                                        <td>{{ $data->decrypted_telp }}</td>
                                        <td class="text-nowrap">{{ $data->decrypted_jabatan }}</td>
                                        <td>
                                            @if(!empty($data->instansi))
                                                {{ $data->instansi }}
                                            @endif
                                        </td>
                                        <td>{{ $data->decrypted_username }}</td>
                                        <td>{{ $data->email }}</td>
                                        <td>
                                            @if(!empty($data->role))
                                                {{ $data->role }}
                                            @endif
                                        </td>

                                    </tr>
                                    @php
                                    $number++;
                                    @endphp

                                    @empty
                                        <tr>
                                            <td colspan="12" style="text-align: center">Belum Ada Data Pengguna</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="row mb-3">
                                {{ $dataUsers->links() }}
                            </div>
                            <div class="row mb-3">
                                <p>
                                    {{-- Menampilkan <strong>{{ $dataUsers->firstItem() }}</strong>–<strong>{{ $dataUsers->lastItem() }}</strong>
                                    dari total <strong>{{ $dataUsers->total() }}</strong> data --}}
                                    Total <strong>{{ $dataUsers->total() }}</strong> data
                                </p>
                            </div>
                        </div>
                    </div>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="ModalEditUser" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Edit Akun</b></h5>
                    <button wire:click="HideModalEditUser" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="EditUser">
                        @csrf
                        <div class="row mb-3">
                            <input type="hidden" name="idEdit" id="idEdit" wire:model="idEdit" class="form-control" readonly>
                        </div>

                        <div class="row mb-3">
                            <label for="usernameEdit" class="col-sm-2 col-form-label">Username
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <input type="text" name="usernameEdit" id="usernameEdit" wire:model="usernameEdit" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="nip_nikEdit" class="col-sm-2 col-form-label">NIP/NIK <span style="color: red">*</span></label>
                            <div class="col-sm-10">
                                <input type="text" name="nip_nikEdit" id="nip_nikEdit" wire:model="nip_nikEdit" class="form-control" autocomplete="off" {{ $cek == true ? 'readonly' : '' }} onkeypress="return hanyaAngka(event)">
                                @error('nip_nikEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="emailEdit" class="col-sm-2 col-form-label">email
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <input type="email" name="emailEdit" id="emailEdit" wire:model="emailEdit" class="form-control" autocomplete="off">
                                @error('emailEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="telp_e" class="col-sm-2 col-form-label">Telp
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <input type="text" name="telp_e" id="telp_e" wire:model="telp_e" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                @error('telp_e')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="nameEdit" class="col-sm-2 col-form-label">Nama
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <input type="text" name="nameEdit" id="nameEdit" wire:model="nameEdit" class="form-control" autocomplete="off">
                                @error('nameEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="gelar_depanEdit" class="col-sm-2 col-form-label">Gelar Depan</label>
                            <div class="col-sm-4">
                                <input type="text" name="gelar_depanEdit" id="gelar_depanEdit" wire:model="gelar_depanEdit" class="form-control" autocomplete="off">
                                @error('gelar_depanEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                            <label for="gelar_belakangEdit" class="col-sm-2 col-form-label">Gelar Belakang</label>
                            <div class="col-sm-4">
                                <input type="text" name="gelar_belakangEdit" id="gelar_belakangEdit" wire:model="gelar_belakangEdit" class="form-control" autocomplete="off">
                                @error('gelar_belakangEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="golonganEdit" class="col-sm-2 col-form-label">Golongan
                                {{-- <span style="color: red">*</span> --}}
                            </label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="golonganEdit" id="golonganEdit" wire:model.live="golonganEdit" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Golongan ---</option>
                                        @foreach ($getPangkats as $resPang)
                                            <option value="{{ $resPang->id }}">{{ $resPang->golongan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('golonganEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="pangkatEdit" class="col-sm-2 col-form-label">Pangkat
                                {{-- <span style="color: red">*</span> --}}
                            </label>
                            <div class="col-sm-10">
                                <input type="text" name="pangkatEdit" id="pangkatEdit" wire:model="pangkatEdit" class="form-control" autocomplete="off" readonly>
                                @error('pangkatEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="jabatanEdit" class="col-sm-2 col-form-label">Jabatan <span
                                    style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <input type="text" name="jabatanEdit" id="jabatanEdit" wire:model="jabatanEdit" class="form-control" autocomplete="off">
                                @error('jabatanEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="instansiEdit" class="col-sm-2 col-form-label">Perangkat Daerah
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="instansiEdit" id="instansiEdit" wire:model="instansiEdit" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih ---</option>
                                        @foreach ($getInstansis as $getInstansi)
                                            <option value="{{ $getInstansi->id }}">{{ $getInstansi->instansi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-2"></div>
                            <div class="col-sm-10">
                                @error('instansiEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="rolesEdit" class="col-sm-2 col-form-label">Roles
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="rolesEdit" id="rolesEdit" wire:model="rolesEdit" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Roles ---</option>
                                        @foreach ($getRoless as $getRoles)
                                            <option value="{{ $getRoles->id }}">{{ $getRoles->role }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2"></div>
                            <div class="col-sm-10">
                                @error('rolesEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div wire:click ="HideModalEditUser" wire:target="HideModalEditUser" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalEditUser">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:loading.remove wire:target="EditUser">
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="EditUser">
                                <button type="button" class="btn btn-success" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="ModalPassword" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Reset Password</b></h5>
                    <button wire:click="HideModalPassword" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="SaveResetPassword">
                        @csrf

                        <div class="row mb-3">
                            <label for="password" class="col-sm-3 col-form-label">Username</label>

                            <div class="col-sm-9">
                                <div class="input-group">
                                    <input type="text" name="usernameReset" id="usernameReset" wire:model="usernameReset" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-sm-3 col-form-label">Password Baru
                                <span style="color: red">*</span>
                            </label>

                            <div class="col-sm-9">
                                <div class="input-group">
                                    <input type="text" name="password_reset" id="password_reset" wire:model="password_reset" class="form-control" autocomplete="off">
                                    <div class="input-group-append">
                                        <span class="input-group-text" onclick="password_show_hide_reset();">
                                            <i class="bi-eye-slash" id="hide_eye_reset"></i>
                                            <i class="bi-eye d-none" id="show_eye_reset"></i>
                                        </span>
                                    </div>
                                </div>
                                @error('password_reset')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9">
                                <div wire:click ="generatePassword" wire:target="generatePassword" wire:loading.remove>
                                    <button type="button" class="btn btn-secondary"><i class="bi bi-bootstrap-reboot"></i>&nbsp;Generate</button>
                                </div>
                                <div wire:loading wire:target="generatePassword">
                                    <button type="button" class="btn btn-secondary" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <div wire:click ="HideModalPassword" wire:target="HideModalPassword" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalPassword">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:loading.remove wire:target="SaveResetPassword">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i>&nbsp;Simpan
                                </button>
                            </div>
                            <div wire:loading wire:target="SaveResetPassword">
                                <button type="button" class="btn btn-success" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('script')
    <script>
            function initSelect2() {
                $('.form-select2').select2({
                    placeholder: '--- Pilihan ---',
                    allowClear: true
                });
                $(".form-select2").on("change", function() {
                    var $this = $(this);
                    var id = ($(this).attr('id'));
                    var selecteditem = $(this).val();
                    @this.set(id, selecteditem)
                });
            }

            function initSelect2Modal() {
                $('.form-select2').select2({
                    placeholder: '--- Pilihan ---',
                    allowClear: true,
                    dropdownParent: $('#ModalEditUser')
                });
            }

            function handleSelect2Change(element) {
                var id = ($(element).attr('id'));
                var selectedValue = $(element).val();
                @this.set(id,selectedValue)
            }

            document.addEventListener('livewire:init', function() {
                initSelect2();
                setTimeout(() => {
                    initSelect2Modal();
                }, 50);
            });
            document.addEventListener('livewire:navigated', function() {
                setTimeout(() => {
                    initSelect2();
                }, 200);
            });

            function hanyaAngka(event) {
                var angka = (event.which) ? event.which : event.keyCode
                if (angka != 46 && angka > 31 && (angka < 48 || angka > 57))
                    return false;
                return true;
            }
        </script>

        <script>
            // Modal Pengguna
            // function initModalAddPengguna() {
            //     document.removeEventListener('ShowModalAddPengguna', handleShowModalAddPengguna);
            //     document.removeEventListener('CloseModalAddPengguna', handleCloseModalAddPengguna);
            //     document.addEventListener('ShowModalAddPengguna', handleShowModalAddPengguna);
            //     document.addEventListener('CloseModalAddPengguna', handleCloseModalAddPengguna);
            // }
            // function handleShowModalAddPengguna() {
            //     const modalEl = document.getElementById('ModalAddPengguna');
            //     if (modalEl) {
            //         const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            //         modal.show();

            //         modalEl.addEventListener(
            //             'shown.bs.modal',
            //             () => {
            //                 setTimeout(() => {
            //                     if (typeof initSelect2Modal === "function") {
            //                         initSelect2Modal();
            //                     }
            //                 }, 200);
            //             },
            //             { once: true }
            //         );
            //     }
            // }
            // function handleCloseModalAddPengguna() {
            //     const modalEl = document.getElementById('ModalAddPengguna');
            //     if (modalEl) {
            //         const modalInstance = bootstrap.Modal.getInstance(modalEl);
            //         if (modalInstance) {
            //             modalInstance.hide();
            //             initSelect2();
            //         }
            //     }
            // }

            // Modal Edit Pengguna
            function initModalEditPengguna() {
                document.removeEventListener('ShowModalEditUser', handleShowModalEditPengguna);
                document.removeEventListener('CloseModalEditUser', handleCloseModalEditPengguna);
                document.addEventListener('ShowModalEditUser', handleShowModalEditPengguna);
                document.addEventListener('CloseModalEditUser', handleCloseModalEditPengguna);
            }
            function handleShowModalEditPengguna() {
                const modalEl = document.getElementById('ModalEditUser');
                if (modalEl) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    modalEl.addEventListener(
                        'shown.bs.modal',
                        () => {
                            setTimeout(() => {
                                if (typeof initSelect2Modal === "function") {
                                    initSelect2Modal();
                                }
                            }, 200);
                        },
                        { once: true }
                    );
                }
            }
            function handleCloseModalEditPengguna() {
                const modalEl = document.getElementById('ModalEditUser');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            // Modal Password
            function initModalPassword() {
                document.removeEventListener('ShowModalPassword', handleShowModalPassword);
                document.removeEventListener('CloseModalPassword', handleCloseModalPassword);
                document.addEventListener('ShowModalPassword', handleShowModalPassword);
                document.addEventListener('CloseModalPassword', handleCloseModalPassword);
            }
            function handleShowModalPassword() {
                const modalEl = document.getElementById('ModalPassword');
                if (modalEl) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    modalEl.addEventListener(
                        'shown.bs.modal',
                        () => {
                            setTimeout(() => {
                                if (typeof initSelect2Modal === "function") {
                                    initSelect2Modal();
                                }
                            }, 200);
                        },
                        { once: true }
                    );
                }
            }
            function handleCloseModalPassword() {
                const modalEl = document.getElementById('ModalPassword');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                // initModalAddPengguna();
                initModalEditPengguna();
                initModalPassword();
            });

            document.addEventListener('livewire:navigated', () => {
                // initModalAddPengguna();
                initModalEditPengguna();
                initModalPassword();
            });
        </script>


        <script>
            $(document).ready(function() {
                window.addEventListener('msgSuksesSimpan', function(){
                    Swal.fire({
                        icon: 'success',
                        title: 'Proses Berhasil',
                        text: 'Data Berhasil Disimpan',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        timer: 2000
                    });
                });

                window.addEventListener('msgEmail', event => {
                    Swal.fire({
                        icon: 'info',
                        title: '<span style=font-size:20px>' + 'e-mail ' + event.detail[0].mailEdit + ' sudah terpakai ?' + '</span>',
                        text: 'Silahkan gunakan e-Mail lain',
                        showConfirmButton: true,
                        allowOutsideClick: false
                    })
                });

                window.addEventListener('msgHapus', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'Username ' + event.detail[0].username + ' Akan Dihapus ?' + '</span>',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Hapus !',
                        cancelButtonText: 'Batal'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('HapusData', event.detail[0].id);
                        }
                    })
                });

                window.addEventListener('msgError', function(){
                    Swal.fire({
                        icon: 'error',
                        title: 'Proses Gagal',
                        text: 'Data Gagal Diproses',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
                    });
                });

                window.addEventListener('msgCekUser', event => {
                    Swal.fire({
                        icon: 'info',
                        title: '<span style=font-size:18px>' + 'Username ' + event.detail[0].cekUser + '<br>' +' sudah terpakai ?' + '</span>',
                        text: 'Silahkan gunakan Username lain',
                        showConfirmButton: true,
                        allowOutsideClick: false
                    })
                });

                window.addEventListener('msgAktif', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'User : ' + event.detail[0].username + '<br>' + ' Akan Diaktifkan ?' + '</span>',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('AktifkanUser', event.detail[0].id);
                        }
                    })
                });
                window.addEventListener('msgNoAktif', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'User : ' + event.detail[0].username + '<br>' + ' Akan Dinon Aktifkan ?' + '</span>',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('AktifkanUser', event.detail[0].id);
                        }
                    })
                });

            });

            function password_show_hide() {
                var x = document.getElementById("password");
                var show_eye = document.getElementById("show_eye");
                var hide_eye = document.getElementById("hide_eye");
                hide_eye.classList.remove("d-none");
                if (x.type === "password") {
                    x.type = "text";
                    show_eye.style.display = "none";
                    hide_eye.style.display = "block";
                } else {
                    x.type = "password";
                    show_eye.style.display = "block";
                    hide_eye.style.display = "none";
                }
            }

            function password_show_hide_confirm() {
                var xx = document.getElementById("password_confirmation");
                var show_eye_x = document.getElementById("show_eye_x");
                var hide_eye_x = document.getElementById("hide_eye_x");
                hide_eye_x.classList.remove("d-none");
                if (xx.type === "password") {
                    xx.type = "text";
                    show_eye_x.style.display = "none";
                    hide_eye_x.style.display = "block";
                } else {
                    xx.type = "password";
                    show_eye_x.style.display = "block";
                    hide_eye_x.style.display = "none";
                }
            }

            function password_show_hide_reset() {
                var x_reset = document.getElementById("password_reset");
                var show_eye_reset = document.getElementById("show_eye_reset");
                var hide_eye_reset = document.getElementById("hide_eye_reset");
                show_eye_reset.classList.remove("d-none");
                if (x_reset.type === "password") {
                    x_reset.type = "text";
                    show_eye_reset.style.display = "none";
                    hide_eye_reset.style.display = "block";
                } else {
                    x_reset.type = "password";
                    show_eye_reset.style.display = "block";
                    hide_eye_reset.style.display = "none";
                }
            }
        </script>

        <script>
            window.addEventListener('reset-select2', event => {
                    $("#instansi").val('');
                    $("#instansi").trigger('change.select2');

                    $("#roles").val('');
                    $("#roles").trigger('change.select2');

                    $("#golongan").val('');
                    $("#golongan").trigger('change.select2');
                });
        </script>
    @endpush
</div>
