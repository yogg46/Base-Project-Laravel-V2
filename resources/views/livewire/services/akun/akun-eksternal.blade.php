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
                <li class="breadcrumb-item active">Akun Eksternal</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Form Akun Eksternal</h5>
                    <p>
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
                                    <input type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Nama/Username/e-Mail/Perangkat Daerah/Role" autocomplete="off" style="font-size: 14px; color:#012970">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive text-wrap">
                            <table class="table table-striped table-bordered responsive" style="vertical-align:middle !important">
                                <thead>
                                    <tr class="bg-header-table font-header-table" style="text-align: center; vertical-align:middle !important">
                                        <th scope="col" class="px-4 py-3">No</th>
                                        @include('livewire.services.akun.table-th-eksternal', [
                                            'name' => 'name',
                                            'displayName' => 'Nama'
                                        ])
                                        @include('livewire.services.akun.table-th-eksternal', [
                                            'name' => 'username',
                                            'displayName' => 'Username'
                                        ])
                                        @include('livewire.services.akun.table-th-eksternal', [
                                            'name' => 'email',
                                            'displayName' => 'email'
                                        ])
                                        @include('livewire.services.akun.table-th-eksternal', [
                                            'name' => 'role',
                                            'displayName' => 'Role'
                                        ])
                                        <th scope="col" class="px-4 py-3">Status Registrasi</th>
                                        @include('livewire.services.akun.table-th-eksternal', [
                                            'name' => 'st_user',
                                            'displayName' => 'Status User'
                                        ])
                                        <th scope="col" class="px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $number = 1;
                                    @endphp

                                    @forelse ($dataUsers as $dataUser)
                                    <tr>
                                        <td>{{ $number }}</td>
                                        <td>{{ $dataUser->decrypted_nama }}</td>
                                        <td>{{ $dataUser->decrypted_username }}</td>
                                        <td>{{ $dataUser->email }}</td>
                                        <td>
                                            @if(!empty($dataUser->role))
                                                {{ $dataUser->role }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($dataUser->st_user == 'R')
                                                <button type="button" class="btn btn-outline-primary btn-sm">
                                                    Registrasi
                                                </button>
                                                <span>Belum Melengkapi Data</span>
                                            @elseif($dataUser->st_user == 'N' && $dataUser->roles == 4)
                                                <button type="button" class="btn btn-outline-primary btn-sm">
                                                    Belum Verifikasi
                                                </button>
                                            @elseif($dataUser->st_user == 'N' && $dataUser->roles == 5)
                                                <button type="button" class="btn btn-outline-primary btn-sm">
                                                    Sudah Verifikasi
                                                </button>
                                            @elseif($dataUser->st_user == 'Y' && $dataUser->roles == 5)
                                                <button type="button" class="btn btn-outline-success btn-sm">
                                                    Sudah Verifikasi
                                                </button>
                                            @endif
                                        </td>
                                        <td class="text-nowrap" style="text-align: center">
                                            @if($dataUser->st_user == 'Y')
                                                <button type="button" class="btn btn-outline-success btn-sm">
                                                    Aktif
                                                </button>
                                            @elseif($dataUser->st_user == 'N')
                                                <button type="button" class="btn btn-outline-danger btn-sm">
                                                    Tidak Aktif
                                                </button>
                                            @endif
                                        </td>
                                        <td class="text-nowrap" style="text-align: center">

                                                @if($dataUser->st_user != 'R')
                                                    <button wire:click="verifikasiAkun('{{ $dataUser->id }}')" wire:target="verifikasiAkun('{{ $dataUser->id }}')" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Verifikasi Akun">
                                                        <i class="bi bi-upc-scan"></i>
                                                    </button>
                                                    <div wire:loading wire:target="verifikasiAkun('{{ $dataUser->id }}')">
                                                        <button class="btn btn-outline-primary btn-sm mb-1" type="button" disabled>
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            <span class="visually-hidden">Loading...</span>
                                                        </button>
                                                    </div>
                                                @endif

                                                @if($dataUser->st_user != 'R' && $dataUser->roles == 5 )
                                                    <button wire:click="resetPassword('{{ $dataUser->id }}')" wire:target="resetPassword('{{ $dataUser->id }}')" wire:loading.remove type="button" class="btn btn-outline-dark btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Reset Password">
                                                        <i class="bi bi-bootstrap-reboot"></i>
                                                    </button>
                                                    <div wire:loading wire:target="resetPassword('{{ $dataUser->id }}')">
                                                        <button class="btn btn-outline-dark btn-sm mb-1" type="button" disabled>
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                            <span class="visually-hidden">Loading...</span>
                                                        </button>
                                                    </div>
                                                @endif

                                                @if($dataUser->st_user == 'Y')
                                                    <button wire:click="ConfirmDelete('{{ $dataUser->id }}')" wire:target="ConfirmDelete('{{ $dataUser->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Non Aktifkan Akun">
                                                        <i class="bi bi-eraser-fill"></i>
                                                    </button>
                                                    <div wire:loading wire:target="ConfirmDelete('{{ $dataUser->id }}')">
                                                        <button class="btn btn-outline-danger btn-sm mb-1" type="button" disabled>
                                                            <span class="spinner-border spinner-border-sm" role="status"
                                                                aria-hidden="true"></span>
                                                            <span class="visually-hidden">Loading...</span>
                                                        </button>
                                                    </div>
                                                @endif
                                        </td>
                                    </tr>
                                    @php
                                    $number++;
                                    @endphp

                                    @empty
                                        <tr>
                                            <td colspan="8" style="text-align: center">Belum Ada Data Pengguna</td>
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
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="ModalUser" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Verifikasi Akun</b></h5>
                    <button wire:click="HideModalUser" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form class="form-horizontal" method="post">
                        @csrf

                        <div class="table-responsive text-wrap">
                            <table class="table table-striped table-bordered responsive" style="vertical-align:middle !important">
                                <thead>
                                    <tr class="bg-header-table font-header-table" style="text-align: center; vertical-align:middle !important"></tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Username</td>
                                        <td>:</td>
                                        <td>{{ $username }}</td>
                                    </tr>
                                    <tr>
                                        <td>email</td>
                                        <td>:</td>
                                        <td>{{ $email }}</td>
                                    </tr>
                                    <tr>
                                        <td>NIK</td>
                                        <td>:</td>
                                        <td>{{ $nik }}</td>
                                    </tr>
                                    <tr>
                                        <td>Nama</td>
                                        <td>:</td>
                                        <td>{{ $nama }}</td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td>{{ $alamat }}</td>
                                    </tr>
                                    <tr>
                                        <td>No. Telp</td>
                                        <td>:</td>
                                        <td>{{ $telp }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            @if($status == 'N')
                                                <button type="button" class="btn btn-outline-danger btn-sm">
                                                    Belum Verifikasi
                                                </button>
                                            @elseif($status == 'Y')
                                                <button type="button" class="btn btn-outline-success btn-sm">
                                                    Sudah Verifikasi
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Aksi
                                        </td>
                                        <td>:</td>
                                        <td>
                                            <button wire:click="HideModalUser" wire:target="HideModalUser" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Batal">
                                                Tutup
                                            </button>
                                            <div wire:loading wire:target="HideModalUser">
                                                <button class="btn btn-outline-primary btn-sm" type="button" disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true">
                                                    </span>
                                                    <span class="visually-hidden">Loading...</span>
                                                </button>
                                            </div>

                                            @if($status == 'N')
                                                <button wire:click="confirmAktif('{{ $idView }}')" wire:target="confirmAktif('{{ $idView }}')" wire:loading.remove type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Set Tidak Aktif">
                                                    Setujui/Aktifkan
                                                </button>
                                                <div wire:loading wire:target="confirmAktif('{{ $idView }}')">
                                                    <button class="btn btn-outline-success btn-sm" type="button" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true">
                                                        </span>
                                                        <span class="visually-hidden">Loading...</span>
                                                    </button>
                                                </div>

                                            @elseif($status == 'Y')
                                                <button wire:click="confirmAktif('{{ $idView }}')" wire:target="confirmAktif('{{ $idView }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Set Tidak Aktif">
                                                    Tidak Disetujui/Non Aktif
                                                </button>
                                                <div wire:loading wire:target="confirmAktif('{{ $idView }}')">
                                                    <button class="btn btn-outline-danger btn-sm" type="button" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true">
                                                        </span>
                                                        <span class="visually-hidden">Loading...</span>
                                                    </button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align: center; vertical-align: center">
                                            @if($progressBar == 'Y')
                                                <div class="spinner-border text-danger" role="status">
                                                    <span class="visually-hidden">Processing...</span>
                                                </div>
                                                <span>&nbsp;Mohon Tunggu Sedang Verifikasi e-Mail ...</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
                                    <input type="text" name="password" id="password" wire:model="password" class="form-control" autocomplete="off">
                                    <div class="input-group-append">
                                        <span class="input-group-text" onclick="password_show_hide_reset();">
                                            <i class="bi-eye-slash" id="hide_eye_reset"></i>
                                            <i class="bi-eye d-none" id="show_eye_reset"></i>
                                        </span>
                                    </div>
                                </div>
                                @error('password')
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
            function initModalUser() {
                document.removeEventListener('ShowModalUser', handleShowModalUser);
                document.removeEventListener('CloseModalUser', handleCloseModalUser);
                document.addEventListener('ShowModalUser', handleShowModalUser);
                document.addEventListener('CloseModalUser', handleCloseModalUser);
            }
            function handleShowModalUser() {
                const modalEl = document.getElementById('ModalUser');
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
            function handleCloseModalUser() {
                const modalEl = document.getElementById('ModalUser');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                }
            }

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
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                initModalUser();
                initModalPassword();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalUser();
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
                window.addEventListener('msgHapus', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'User : ' + event.detail[0].username + '<br>' +' Akan Di Non Aktifkan ?' + '</span>',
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
                        }else{
                            @this.call('verifikasiAkun', event.detail[0].id);
                        }
                    })
                });
                window.addEventListener('msgNoAktif', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'User : ' + event.detail[0].username + '<br>' + ' Akan Di Non Aktifkan ?' + '</span>',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('AktifkanUser', event.detail[0].id);
                        }else{
                            @this.call('verifikasiAkun', event.detail[0].id);
                        }
                    })
                });
                window.addEventListener('msgSuksesSend', function(){
                    Swal.fire({
                        title: 'Mohon Tunggu...',
                        text: 'Sedang Mengirim email',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        didOpen: () => {
                        Swal.showLoading();
                        }
                    });
                    setTimeout(() => {
                    Swal.close();
                    Swal.fire('Proses Berhasil', 'Akun Aktif, email Berhasil Dikirim.', 'success');
                    }, 2000);
                });
                window.addEventListener('msgSuksesBatal', function(){
                    Swal.fire({
                        title: 'Mohon Tunggu...',
                        text: 'Sedang Mengirim email',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        didOpen: () => {
                        Swal.showLoading();
                        }
                    });
                    setTimeout(() => {
                    Swal.close();
                    Swal.fire('Proses Berhasil', 'Akun Nonaktif, email Berhasil Dikirim.', 'success');
                    }, 2000);
                });
                window.addEventListener('msgSuksesHapus', function(){
                    Swal.fire({
                        title: 'Mohon Tunggu...',
                        text: 'Sedang Mengirim email',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        didOpen: () => {
                        Swal.showLoading();
                        }
                    });
                    setTimeout(() => {
                    Swal.close();
                    Swal.fire('Proses Berhasil', 'Akun Telah Dihapus, email Berhasil Dikirim.', 'success');
                    }, 2000);
                });
            });
        </script>

        <script>
            function password_show_hide_reset() {
                var x_reset = document.getElementById("password");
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
    @endpush
</div>
