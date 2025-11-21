<div>
    <div class="pagetitle">
        <h1>Profile Pengguna</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Profile Pengguna</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Profile Pengguna</h5>
                    <form class="form-horizontal" method="post" wire:submit.prevent="SaveProfile">
                        @csrf

                        @if(Auth::user()->roles == 1 || Auth::user()->roles == 2 || Auth::user()->roles == 3)
                            <div class="row mt-3">
                                <div class="row mb-3">
                                    <label for="nip" class="col-sm-2 col-form-label">NIP <span style="color: red">**</span></label>
                                    <div class="col-sm-10">
                                        <input type="nip" name="nip" id="nip" wire:model.defer="nip" class="form-control @error('nip') is-invalid @enderror" autocomplete="off" readonly>
                                        @error('nip')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama <span style="color: red">**</span>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text" name="nama" id="nama" wire:model.defer="nama"
                                            class="form-control @error('nama') is-invalid @enderror" autocomplete="off" readonly>
                                        @error('nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="jabatan" class="col-sm-2 col-form-label">Jabatan <span style="color: red">**</span>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text" name="jabatan" id="jabatan" wire:model.defer="jabatan"
                                            class="form-control @error('jabatan') is-invalid @enderror" autocomplete="off" readonly>
                                        @error('jabatan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="email" class="col-sm-2 col-form-label">email <span style="color: red">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="email" id="email" wire:model.defer="email" class="form-control @error('email') is-invalid @enderror" autocomplete="off">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <label for="label1" class="col-sm-12 col-form-label"><span style="color: red">*&nbsp;&nbsp;</span> Data Wajib Diisi</label>
                                </div>
                                <div class="row mb-3">
                                    <label for="label2" class="col-sm-12 col-form-label"><span style="color: red">**</span> Data Tidak Bisa Diganti, Untuk Mengganti Silahkan Menghubungi Administrator</label>
                                </div>
                            </div>
                            <div class="footer" style="text-align:left">
                                <div wire:loading.remove wire:target="SaveProfile">
                                    <button type="submit" class="btn btn-success"><i
                                            class="bi bi-save"></i>&nbsp;Simpan</button>
                                </div>
                                <div wire:loading wire:target="SaveProfile">
                                    <button type="button" class="btn btn-success" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>
                            </div>
                        @elseif(Auth::user() == 5)
                            <div class="row mt-3">
                                <div class="row mb-3">
                                    <label for="nik" class="col-sm-2 col-form-label">NIK <span style="color: red">**</span></label>
                                    <div class="col-sm-10">
                                        <input type="nik" name="nik" id="nik" wire:model.defer="nik" class="form-control @error('nik') is-invalid @enderror" autocomplete="off" readonly>
                                        @error('nik')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text" name="nama" id="nama" wire:model.defer="nama"
                                            class="form-control @error('nama') is-invalid @enderror" autocomplete="off">
                                        @error('nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text" name="alamat" id="alamat" wire:model.defer="alamat"
                                            class="form-control @error('alamat') is-invalid @enderror" autocomplete="off">
                                        @error('alamat')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="telp" class="col-sm-2 col-form-label">No. Telp <span style="color: red">*</span>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text" name="telp" id="telp" wire:model.defer="telp" class="form-control @error('telp') is-invalid @enderror" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                        @error('telp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="email" class="col-sm-2 col-form-label">email <span style="color: red">*</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="email" id="email" wire:model.defer="email" class="form-control @error('email') is-invalid @enderror" autocomplete="off">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                 <div class="row">
                                    <label for="label1" class="col-sm-12 col-form-label"><span style="color: red">*&nbsp;&nbsp;</span> Data Wajib Diisi</label>
                                </div>
                                <div class="row mb-3">
                                    <label for="label2" class="col-sm-12 col-form-label"><span style="color: red">**</span> Data Tidak Bisa Diganti, Untuk Mengganti Silahkan Menghubungi Administrator</label>
                                </div>
                            </div>
                            <div class="footer" style="text-align:left">
                                <div wire:loading.remove wire:target="SaveProfile">
                                    <button type="submit" class="btn btn-success"><i
                                            class="bi bi-save"></i>&nbsp;Simpan</button>
                                </div>
                                <div wire:loading wire:target="SaveProfile">
                                    <button type="button" class="btn btn-success" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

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

            });
        </script>

        <script>
            function hanyaAngka(event) {
                var angka = (event.which) ? event.which : event.keyCode
                if (angka != 46 && angka > 31 && (angka < 48 || angka > 57))
                    return false;
                return true;
            }
        </script>
    @endpush
</div>
