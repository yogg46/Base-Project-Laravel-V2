<div>
    @push('style')
    <style>
        .bg-header-table {
            background-image: linear-gradient(180deg, #4c8bbf, #0c5896);
        }

        .font-header-table {
            color: white;
            text-align: left;
            vertical-align: center;
        }
    </style>
    @endpush

    <div class="pagetitle">
        <h1>Golongan Pangkat</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Golongan Pangkat</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Form Golongan Pangkat</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <form class="form-horizontal" wire:submit.prevent="SaveGolongan" method="POST">
                                    @csrf
                                    <div class="row mt-3 mb-3">
                                        <label for="golongan" class="col-sm-3 col-form-label">Golongan<span
                                                style="color: red">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="golongan" id="golongan" wire:model="golongan"
                                                class="form-control" autocomplete="off">
                                            @error('golongan')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mt-3 mb-3">
                                        <label for="pangkat" class="col-sm-3 col-form-label">Pangkat<span
                                                style="color: red">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" name="pangkat" id="pangkat" wire:model="pangkat"
                                                class="form-control" autocomplete="off">
                                            @error('pangkat')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="footer d-flex">
                                        <div wire:loading.remove wire:click="backPage" wire:target="backPage">
                                            <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i>&nbsp;Kembali</button>
                                        </div>
                                        <div wire:loading wire:target="backPage">
                                            <button type="button" class="btn btn-secondary" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                Progres...
                                            </button>
                                        </div>
                                        &nbsp;
                                        <div wire:loading.remove wire:target="SaveGolongan">
                                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                                        </div>
                                        <div wire:loading wire:target="SaveGolongan">
                                            <button type="button" class="btn btn-success" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                Progres...
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="table-responsive text-wrap">
                                        <table class="table table-bordered responsive"
                                            style="vertical-align:middle !important">
                                            <thead>
                                                <tr class="bg-header-table font-header-table">
                                                    <th scope="col">No</th>
                                                    <th scope="col">Golongan</th>
                                                    <th scope="col">Pangkat</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1. </td>
                                                    <td>{{ $golongan }}</td>
                                                    <td>{{ $pangkat }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('script')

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
                    text: 'Data Gagal Disimpan',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 2000
                });
            });
        });
    </script>

    @endpush
</div>
