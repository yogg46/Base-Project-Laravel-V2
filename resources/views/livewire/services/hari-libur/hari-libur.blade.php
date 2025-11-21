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
        <h1>Hari Libur</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Hari Libur</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Hari Libur</h5>
                        <form class="form-horizontal" method="post" wire:submit.prevent="saveLibur">
                        @csrf

                            <div class="row mb-3 mt-3">
                                <div class="col-md-4 d-flex align-items-center ">
                                    <label for="tanggal" class="col-md-3 col-form-label">Tanggal
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="ms-3" style="width:50%">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                            <input type="text" name="tanggal" id="tanggal" wire:model="tanggal" class="form-control" autocomplete="off">
                                        </div>
                                        @error('tanggal')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-8 row">
                                    <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</span></label>
                                    <div class="col-sm-10">
                                        <input type="text" name="keterangan" id="keterangan" wire:model="keterangan" class="form-control" autocomplete="off">
                                    </div>
                                </div>
                            </div>

                            <div class="footer">
                                <div wire:loading.remove wire:target="saveLibur">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-save"></i>&nbsp;Simpan
                                    </button>
                                </div>
                                <div wire:loading wire:target="saveLibur">
                                    <button type="button" class="btn btn-success" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>
                            </div>
                        </form>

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
                                <input  type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Search" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped table-bordered responsive" style="vertical-align:middle !important">
                            <thead>
                                <tr class="bg-header-table font-header-table" style="text-align: center; vertical-align:middle !important">
                                    <th scope="col" class="px-4 py-3">No</th>
                                    @include('livewire.services.hari-libur.header-tabel', [
                                            'name' => 'tanggal',
                                            'displayName' => 'Tanggal'
                                            ])
                                    @include('livewire.services.hari-libur.header-tabel', [
                                            'name' => 'keterangan',
                                            'displayName' => 'Keterangan'
                                            ])
                                    <th scope="col" class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $number = 1;
                                @endphp
                                @forelse ($data as $val)
                                <tr style="vertical-align: top">
                                    <td class="text-center">
                                        {{ $number }}.
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($val->tanggal)->isoFormat('DD-MM-YYYY') }}</td>
                                    <td>{{ $val->keterangan }}</td>
                                    <td class="text-center">
                                        <button wire:click="formEdit('{{ $val->id }}')" wire:target="formEdit('{{ $val->id }}')" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <div wire:loading wire:target="formEdit('{{ $val->id }}')">
                                            <button class="btn btn-outline-primary btn-sm mb-1" type="button" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status"
                                                    aria-hidden="true"></span>
                                                <span class="visually-hidden">Loading...</span>
                                            </button>
                                        </div>

                                        <button wire:click="confirmDelete('{{ $val->id }}')" wire:target="confirmDelete('{{ $val->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Delete">
                                            <i class="bi bi-eraser-fill"></i>
                                        </button>
                                        <div wire:loading wire:target="confirmDelete('{{ $val->id }}')">
                                            <button class="btn btn-outline-danger btn-sm mb-1" type="button" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status"
                                                    aria-hidden="true"></span>
                                                <span class="visually-hidden">Loading...</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                    @php
                                        $number++;
                                    @endphp
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align: center">Belum Ada Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="row mb-3">
                            {{ $data->links() }}
                        </div>

                       <div class="row mb-3">
                            <p>
                                {{-- Menampilkan <strong>{{ $data->firstItem() }}</strong>–<strong>{{ $data->lastItem() }}</strong>
                                dari total <strong>{{ $data->total() }}</strong> data --}}
                                Total <strong>{{ $data->total() }}</strong> data
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modalFormEdit" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Edit Hari Libur</b></h5>
                    <button wire:click="hideFormEdit" type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="editLibur">
                        @csrf

                        <div class="row mb-3">
                            <input type="hidden" name="id_e" id="id_e" wire:model="id_e" class="form-control" readonly>
                        </div>

                        <div class="row mb-3 mt-3">
                            <div class="col-md-4 d-flex align-items-center ">
                                <label for="tanggal_e" class="col-md-3 col-form-label">Tanggal
                                    <span style="color: red">*</span>
                                </label>
                                <div class="ms-3" style="width:50%">
                                    <div class="input-group">
                                        {{-- <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="bi bi-calendar"></i>
                                            </span>
                                        </div> --}}
                                        <input type="text" name="tanggal_e" id="tanggal_e" wire:model="tanggal_e" class="form-control" autocomplete="off">

                                    </div>
                                    @error('tanggal_e')
                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8 row">
                                <label for="keterangan_e" class="col-sm-2 col-form-label">Keterangan</span></label>
                                <div class="col-sm-10">
                                    <input type="text" name="keterangan_e" id="keterangan_e" wire:model="keterangan_e" class="form-control" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div wire:click ="hideFormEdit" wire:target="hideFormEdit" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="hideFormEdit">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:target="editLibur" wire:loading.remove >
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="editLibur">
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
    {{-- FlatPicker In Page --}}
        <script>
            function initFlatPicker() {
                const el = document.getElementById("tanggal");

                if (!el) return;

                if (el._flatpickr) {
                    el._flatpickr.destroy();
                }

                flatpickr(el, {
                    dateFormat: "d-m-Y",
                    allowInput: true
                });
            }

            document.addEventListener("livewire:init", () => {
                initFlatPicker();
            });

            document.addEventListener("livewire:navigated", () => {
                setTimeout(() => {
                    initFlatPicker();
                }, 200);
            });
        </script>

        {{-- FlatPicker In Modal --}}
        <script>
            function initFlatPickerModal() {
                const el = document.getElementById("tanggal_e");
                if (!el) return;

                if (el._flatpickr) {
                    el._flatpickr.destroy();
                }

                flatpickr(el, {
                    dateFormat: "d-m-Y",
                    allowInput: true,
                    static: true,
                    appendTo: document.querySelector("#modalFormEdit .modal-body"),
                    position: "auto center"
                });
            }

            function handleModalFormEdit() {
                const modalEl = document.getElementById('modalFormEdit');
                if (modalEl) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    modalEl.addEventListener(
                        'shown.bs.modal',
                        () => {
                            initFlatPickerModal();
                        },
                        { once: true }
                    );
                }
            }

            function handleCloseFormEdit() {
                const modalEl = document.getElementById('modalFormEdit');
                if (modalEl) {
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.addEventListener('showFormEdit', handleModalFormEdit);
                document.addEventListener('closeFormEdit', handleCloseFormEdit);
            });

            document.addEventListener('livewire:navigated', () => {
                document.addEventListener('showFormEdit', handleModalFormEdit);
                document.addEventListener('closeFormEdit', handleCloseFormEdit);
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
                window.addEventListener('msgHapusData', function(){
                    Swal.fire({
                        icon: 'info',
                        title: 'Proses Berhasil',
                        text: 'Data Berhasil Dihapus',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        timer: 2000
                    });
                });
                window.addEventListener('msgCek', event => {
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: 'Tanggal Libur ' +  event.detail[0].cekTanggal + ' Sudah Diinput',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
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
                window.addEventListener('msgCekWaktu', function(){
                    Swal.fire({
                        icon: 'info',
                        title: 'Cek Waktu',
                        text: 'Waktu selesai harus > waktu mulai',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
                    });
                });
                window.addEventListener('msgHapus', event => {
                    Swal.fire({
                        icon: 'question',
                        title: '<span style=font-size:20px>' + 'Tanggal ' + event.detail[0].tanggal + ' Akan Dihapus ?' + '</span>',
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
            });
        </script>
    @endpush
</div>
