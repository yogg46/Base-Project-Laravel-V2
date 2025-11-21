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
        <h1>Data Master</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Perangkat Daerah</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Form Perangkat Daerah</h5>
                    <p>
                        <form class="form-horizontal" method="post" wire:submit.prevent="SaveInstansi">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row mb-3">
                                        <label for="instansi" class="col-sm-2 col-form-label">Perangkat Daerah <span style="color: red">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" name="instansi" id="instansi" wire:model="instansi" class="form-control" autocomplete="off">
                                            @error('instansi')
                                                <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row mb-3">
                                        <label for="link" class="col-sm-2 col-form-label">URL Website</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="link" id="link" wire:model="link" class="form-control" autocomplete="off">
                                            <p><span style="font-size: 14px; font-style: italic">https://contoh.surakarta.go.id</span></p>
                                            @error('link')
                                                <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="kategori" class="col-sm-2 col-form-label">Kategori <span
                                        style="color: red">*</span>
                                </label>
                                <div class="col-sm-10">
                                    <div wire:ignore>
                                        <select name="kategori" id="kategori" wire:model.live="kategori"
                                            class="form-select2" aria-label="Default select example"
                                            style="width:100%" onchange="handleSelect2Change(this)">
                                            <option value="">--- Pilihan ---</option>
                                            @foreach ( $kategoris as $kat)
                                                <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('kategori')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="footer">
                                <div wire:loading.remove wire:target="SaveInstansi">
                                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                                </div>
                                <div wire:loading wire:target="SaveInstansi">
                                    <button type="button" class="btn btn-success" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>
                            </div>
                        </form>
                    </p>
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
                                <div style="padding-right: 20px; padding-top: 10px">Cari</div>
                                <div class="col-sm-5">
                                    <input  type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Perangkat Daerah" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive text-wrap">
                            <table class="table table-striped table-bordered responsive" style="vertical-align:middle !important">
                                <thead>
                                    <tr class="bg-header-table font-header-table" style="text-align: center; vertical-align:middle !important">
                                        <th scope="col" class="px-4 py-3">No</th>
                                        @include('livewire.services.instansi.table-th-instansi', [
                                            'name' => 'instansi',
                                            'displayName' => 'Perangkat Daerah'
                                        ])
                                        @include('livewire.services.instansi.table-th-instansi', [
                                            'name' => 'kategori',
                                            'displayName' => 'Kategori'
                                        ])
                                         @include('livewire.services.instansi.table-th-instansi', [
                                            'name' => 'link',
                                            'displayName' => 'Link'
                                        ])
                                        <th scope="col" class="px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $number = 1;
                                    @endphp
                                    @foreach ($DataInstansi as $instansi)
                                        <tr>
                                            <td>{{ $number }}</td>
                                            <td>{{ $instansi->instansi }}</td>
                                            <td>{{ $instansi->kategori }}</td>
                                            <td>{{ $instansi->link }}</td>
                                            <td class="text-nowrap" style="text-align: center">
                                                <button wire:click="ViewEditInstansi('{{ $instansi->id }}')" wire:target="ViewEditInstansi('{{ $instansi->id }}')" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm mb-1">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>
                                                <div wire:loading wire:target="ViewEditInstansi('{{ $instansi->id }}')">
                                                    <button class="btn btn-outline-primary btn-sm mb-1" type="button" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Loading...</span>
                                                    </button>
                                                </div>

                                                <button wire:click="ConfirmDelete('{{ $instansi->id }}')"
                                                    wire:target="ConfirmDelete('{{ $instansi->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm mb-1">
                                                    <i class="bi bi-eraser-fill"></i>
                                                </button>
                                                <div wire:loading wire:target="ConfirmDelete('{{ $instansi->id }}')">
                                                    <button class="btn btn-outline-danger btn-sm mb-1" type="button" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Loading...</span>
                                                    </button>
                                                </div>

                                            </td>
                                        </tr>
                                        @php
                                        $number++;
                                        @endphp
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row mb-3">
                                {{ $DataInstansi->links() }}
                            </div>
                            <div class="row mb-3">
                                <p>
                                    {{-- Menampilkan <strong>{{ $DataInstansi->firstItem() }}</strong>–<strong>{{ $DataInstansi->lastItem() }}</strong>
                                    dari total <strong>{{ $DataInstansi->total() }}</strong> data --}}
                                    Total <strong>{{ $DataInstansi->total() }}</strong> data
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="ModalEditInstansi" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Edit Perangkat Daerah</b></h5>
                    <button wire:click="HideModalEditInstansi" type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="EditInstansi">
                        @csrf
                        <div class="row mb-3">
                            <input type="hidden" name="idEdit" id="idEdit" wire:model="idEdit" class="form-control" readonly>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-2 col-form-label">Perangkat Daerah <span style="color: red">*</span></div>
                            <div class="col-sm-10">
                                <input type="text" name="instansiEdit" id="instansiEdit" wire:model="instansiEdit" class="form-control" autocomplete="off">
                                @error('instansiEdit')
                                    <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row mb-3">
                                    <label for="linkEdit" class="col-sm-2 col-form-label">URL Website</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="linkEdit" id="linkEdit" wire:model="linkEdit" class="form-control" autocomplete="off">
                                        <p><span style="font-size: 14px; font-style: italic">https://contoh.surakarta.go.id</span></p>
                                        @error('linkEdit')
                                            <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="kategoriEdit" class="col-sm-2 col-form-label">Kategori <span
                                    style="color: red">*</span>
                            </label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="kategoriEdit" id="kategoriEdit" wire:model.live="kategoriEdit"
                                        class="form-select2" aria-label="Default select example"
                                        style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilihan ---</option>
                                        @foreach ( $kategoris as $kat)
                                            <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kategoriEdit')
                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="modal-footer">
                            <div wire:click ="HideModalEditInstansi" wire:target="HideModalEditInstansi" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalEditInstansi">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:target="EditInstansi" wire:loading.remove >
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="EditInstansi">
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
                    dropdownParent: $('#ModalEditInstansi')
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
        </script>

        <script>
            function initModalInstansi() {
                document.removeEventListener('ShowModalEditInstansi', handleShowModal);
                document.removeEventListener('CloseModalEditInstansi', handleCloseModal);

                document.addEventListener('ShowModalEditInstansi', handleShowModal);
                document.addEventListener('CloseModalEditInstansi', handleCloseModal);
            }

            function handleShowModal() {
                const modalEl = document.getElementById('ModalEditInstansi');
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
                const modalEl = document.getElementById('ModalEditInstansi');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                initModalInstansi();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalInstansi();
            });
        </script>

        <script>
            window.addEventListener('reset-select2', event => {
                $("#kategori").val('');
                $("#kategori").trigger('change.select2');

                $("#kategoriEdit").val('');
                $("#kategoriEdit").trigger('change.select2');

                $("#kelembagaan").val('');
                $("#kelembagaan").trigger('change.select2');

                $("#kelembagaanEdit").val('');
                $("#kelembagaanEdit").trigger('change.select2');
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

            window.addEventListener('msgHapus', event => {
                Swal.fire({
                    icon: 'question',
                    title: '<span style=font-size:20px>' + 'Instansi ' + event.detail[0].instansi + ' Akan Dihapus ?' + '</span>',
                    showCancelButton: true,
                    allowOutsideClick: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Hapus !',
                    cancelButtonText: 'Batal'

                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.call('HapusData', event.detail[0].id);
                    }
                })
            });

            window.addEventListener('msgTerpakai', function(){
                Swal.fire({
                    icon: 'warning',
                    title: 'Proses Gagal',
                    text: 'Data Instansi Telah Digunakan Pada Menu Support PPID',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 2000
                });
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

    {{-- <script>
        $(document).ready(function() {
            window.addEventListener('ShowModalEditInstansi', event => {
                $("#ModalEditInstansi").modal('show');
            })
            window.addEventListener('CloseModalEditInstansi', event => {
                $("#ModalEditInstansi").modal('hide');
                window.location.reload();
            })
        });
    </script> --}}
    @endpush
</div>
