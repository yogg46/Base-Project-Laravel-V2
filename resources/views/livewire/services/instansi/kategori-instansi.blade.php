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
        <h1>Kategori</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Kategori Perangkat Daerah</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Form Kategori</h5>
                        <form class="form-horizontal" method="post" wire:submit.prevent="SaveKategori">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row mt-3 mb-3">
                                        <label for="urutan" class="col-sm-3 col-form-label">Urutan<span style="color: red">*</span></label>
                                        <div class="col-sm-4">
                                            <input type="text" name="urutan" id="urutan" wire:model="urutan" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                            @error('urutan')
                                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mt-3 mb-3">
                                        <label for="kategori" class="col-sm-3 col-form-label">Kategori<span style="color: red">*</span></label>
                                        <div class="col-sm-4">
                                            <input type="text" name="kategori" id="kategori" wire:model="kategori" class="form-control" autocomplete="off">
                                            @error('kategori')
                                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="publish" class="col-sm-3 col-form-label">Publish <span style="color: red">*</span>
                                        </label>
                                        <div class="col-sm-4">
                                            <div wire:ignore>
                                                <select name="publish" id="publish" wire:model.live="publish" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                    <option value="">--- Pilihan ---</option>
                                                    @foreach ($Statuss->sortBy('status') as $Status)
                                                        <option value="{{ $Status->status }}">{{ $Status->deskripsi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('publish')
                                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="footer">
                                        <div wire:loading.remove wire:target="SaveKategori">
                                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                                        </div>
                                        <div wire:loading wire:target="SaveKategori">
                                            <button type="button" class="btn btn-success" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                Progres...
                                            </button>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        {{-- <h5 class="card-title">Kategori Berita</h5> --}}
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
                                                <div style="padding-right: 20px; padding-top: 10px">Cari</div>
                                                <div class="col-sm-6">
                                                    <input  type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Kategori" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <table class="table table-bordered responsive" style="vertical-align:middle !important">
                                            <thead>
                                                <tr class="bg-header-table font-header-table">
                                                    {{-- <th scope="col">No</th> --}}
                                                    @include('livewire.services.instansi.table-th-kategori', [
                                                        'name'  => 'urutan',
                                                        'displayName'   => 'No'
                                                    ])
                                                    @include('livewire.services.instansi.table-th-kategori', [
                                                        'name'  => 'kategori',
                                                        'displayName'   => 'Kategori'
                                                    ])
                                                    @include('livewire.services.instansi.table-th-kategori', [
                                                        'name'  => 'publish',
                                                        'displayName'   => 'Publish'
                                                    ])
                                                    <th scope="col">Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>


                                                @forelse ($Kategoris as $Kategori)
                                                    <tr>
                                                        <td>{{ $Kategori->urutan }}</td>
                                                        <td>{{ $Kategori->kategori }}</td>
                                                        <td>
                                                            @if ($Kategori->publish == 'Y')
                                                            <button wire:click="confirmPublish('{{ $Kategori->id }}')" wire:target="confirmPublish('{{ $Kategori->id }}')" wire:loading.remove type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Tidak dipublish">
                                                                <i class="bi bi-eye-fill"></i>
                                                            </button>
                                                            <div wire:loading wire:target="confirmPublish('{{ $Kategori->id }}')">
                                                                <button class="btn btn-outline-success btn-sm" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                                        aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </button>
                                                            </div>
                                                            @else
                                                                <button wire:click="confirmPublish('{{ $Kategori->id }}')" wire:target="confirmPublish('{{ $Kategori->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Publish">
                                                                    <i class="bi bi-eye-slash-fill"></i>
                                                                </button>
                                                                <div wire:loading wire:target="confirmPublish('{{ $Kategori->id }}')">
                                                                    <button class="btn btn-outline-danger btn-sm" type="button" disabled>
                                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                                            aria-hidden="true"></span>
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </button>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <button wire:click="EditKategori('{{ $Kategori->id }}')" wire:target="EditKategori('{{ $Kategori->id }}')" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Edit">
                                                                <i class="bi bi-pencil-fill"></i>
                                                            </button>
                                                            <div wire:loading wire:target="EditKategori('{{ $Kategori->id }}')">
                                                                <button class="btn btn-outline-primary btn-sm" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                                        aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </button>
                                                            </div>

                                                            @if($Kategori->id != '787841e9-3c10-489a-ab44-db3a70e98820')
                                                                <button wire:click="ConfirmDelete('{{ $Kategori->id }}')" wire:target="ConfirmDelete('{{ $Kategori->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Delete">
                                                                    <i class="bi bi-eraser-fill"></i>
                                                                </button>
                                                                <div wire:loading wire:target="ConfirmDelete('{{ $Kategori->id }}')">
                                                                    <button class="btn btn-outline-danger btn-sm" type="button" disabled>
                                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                                            aria-hidden="true"></span>
                                                                        <span class="visually-hidden">Loading...</span>
                                                                    </button>
                                                                </div>
                                                            @endif
                                                        </td>
                                                    </tr>

                                                @empty
                                                    <tr style="text-align: center">
                                                        <td colspan="4">Belum Ada Data</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>
                                        </table>
                                        <div class="row mb-3">
                                            {{ $Kategoris->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self class="modal fade" id="ModalEditKategori" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Edit</b></h5>
                    <button wire:click="HideModalEditKategori" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="SaveKategoriEdit">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-sm-12">
                                <input type="hidden" name="idEdit" id="idEdit" wire:model="idEdit" class="form-control" autocomplete="off">
                            </div>
                        </div>

                        <div class="row mt-3 mb-3">
                            <label for="urutanEdit" class="col-sm-3 col-form-label">Urutan<span style="color: red">*</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="urutanEdit" id="urutanEdit" wire:model="urutanEdit" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                @error('urutanEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mt-3 mb-3">
                            <label for="kategoriEdit" class="col-sm-3 col-form-label">Kategori<span style="color: red">*</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="kategoriEdit" id="kategoriEdit" wire:model="kategoriEdit" class="form-control" autocomplete="off">
                                @error('kategoriEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="publishEdit" class="col-sm-3 col-form-label">Publish <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-4">
                                <div wire:ignore>
                                    <select name="publishEdit" id="publishEdit" wire:model.live="publishEdit" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilihan ---</option>
                                        @foreach ( $Statuss->sortBy('status') as $Status)
                                            <option value="{{ $Status->status }}">{{ $Status->deskripsi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('publishEdit')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="modal-footer">
                            <div wire:click ="HideModalEditKategori" wire:target="HideModalEditKategori" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalEditKategori">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:target="SaveKategoriEdit" wire:loading.remove >
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="SaveKategoriEdit">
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
                    dropdownParent: $('#ModalEditKategori')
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
            function initModalKategori() {
                document.removeEventListener('ShowModalEditKategori', handleShowModal);
                document.removeEventListener('CloseModalEditKategori', handleCloseModal);

                document.addEventListener('ShowModalEditKategori', handleShowModal);
                document.addEventListener('CloseModalEditKategori', handleCloseModal);
            }
            function handleShowModal() {
                const modalEl = document.getElementById('ModalEditKategori');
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
            function handleCloseModal() {
                const modalEl = document.getElementById('ModalEditKategori');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                initModalKategori();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalKategori();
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
                        text: 'Data Gagal Disimpan',
                        showConfirmButton: true,
                        allowOutsideClick: false
                        // timer: 2000
                    });
                });

                window.addEventListener('msgPublish', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'Kategori ' + event.detail[0].kategori + ' Akan Dipublish ?' + '</span>',
                        text: '',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('PublishData', event.detail[0].id);
                        }
                    })
                });
                window.addEventListener('msgNoPublish', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'Kategori ' + event.detail[0].kategori + ' Tidak Dipublish ?' + '</span>',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('PublishData', event.detail[0].id);
                        }
                    })
                });

                window.addEventListener('msgSuksesHapus', function(){
                    Swal.fire({
                        icon: 'info',
                        title: 'Proses Berhasil',
                        text: 'Data Berhasil Dihapus',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        timer: 2000
                    });
                });

                window.addEventListener('msgTerpakai', function(){
                    Swal.fire({
                        icon: 'warning',
                        title: 'Proses Gagal',
                        text: 'Data Kategori Telah Digunakan Pada Menu Perangkat Daerah',
                        showConfirmButton: true,
                        allowOutsideClick: false
                        // timer: 2000
                    });
                });

                window.addEventListener('msgHapus', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'Kategori ' + event.detail[0].kategori + ' Akan Dihapus ?' + '</span>',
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

                window.addEventListener('reset-select2', event => {
                    $("#publish").val('');
                    $("#publish").trigger('change.select2');

                    $("#publishEdit").val('');
                    $("#publishEdit").trigger('change.select2');
                });
            });
        </script>

    @endpush
</div>
