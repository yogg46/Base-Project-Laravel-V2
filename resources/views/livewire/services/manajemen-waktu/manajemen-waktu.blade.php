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
        <h1>Kelola Waktu</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Kelola Waktu</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Kelola Waktu</h5>
                        <form class="form-horizontal" method="post" wire:submit.prevent="saveWaktu">
                        @csrf

                            <div class="row mb-3 mt-3">
                                <div class="col-md-3 d-flex align-items-center ">
                                    <label for="waktu_mulai" class="col-form-label">Waktu Mulai
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="ms-3" style="width:60%">
                                        <div wire:ignore>
                                            <select name="waktu_mulai" id="waktu_mulai" wire:model="waktu_mulai" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Waktu ---</option>
                                                @foreach ($jam_mulai as $item)
                                                    <option value="{{ $item }}">{{ $item }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('waktu_mulai')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3 d-flex align-items-center">
                                    <label for="waktu_selesai" class=" ms-3 col-form-label">Waktu Selesai
                                        <span style="color: red">*</span>
                                    </label>
                                    <div class="ms-3" style="width:55%">
                                        <div wire:ignore>
                                            <select name="waktu_selesai" id="waktu_selesai" wire:model="waktu_selesai" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Waktu ---</option>
                                                @foreach ($jam_selesai as $item)
                                                    <option value="{{ $item }}">{{ $item }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('waktu_selesai')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 row">
                                    <label for="keterangan" class="col-sm-3 col-form-label">Keterangan <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="keterangan" id="keterangan" wire:model="keterangan" class="form-control" autocomplete="off">
                                         @error('keterangan')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="footer">
                                <div wire:loading.remove wire:target="saveWaktu">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-save"></i>&nbsp;Simpan
                                    </button>
                                </div>
                                <div wire:loading wire:target="saveWaktu">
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
                                    @include('livewire.services.manajemen-waktu.header-tabel', [
                                            'name' => 'waktu_awal',
                                            'displayName' => 'Waktu Awal'
                                            ])
                                    @include('livewire.services.manajemen-waktu.header-tabel', [
                                            'name' => 'waktu_akhir',
                                            'displayName' => 'Waktu Akhir'
                                            ])
                                    <th scope="col" class="px-4 py-3">Keterangan</th>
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
                                    <td>{{ \Carbon\Carbon::parse($val->waktu_awal)->isoFormat('HH:mm') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($val->waktu_akhir)->isoFormat('HH:mm') }}</td>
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
                    <h5 class="modal-title" style="color: white"><b>Form Edit Kelola Waktu</b></h5>
                    <button wire:click="hideFormEdit" type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="editWaktu">
                        @csrf

                        <div class="row mb-3">
                            <input type="hidden" name="id_e" id="id_e" wire:model="id_e" class="form-control" readonly>
                        </div>

                        <div class="row mb-3">
                            <label for="waktu_mulai_e" class="col-sm-2 col-form-label">Waktu Mulai
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-3">
                                <div wire:ignore>
                                    <select name="waktu_mulai_e" id="waktu_mulai_e" wire:model="waktu_mulai_e" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Waktu ---</option>
                                        @foreach ($jam_mulai_e as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('waktu_mulai_e')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>

                            <label for="waktu_selesai_e" class="col-sm-2 col-form-label">Waktu Selesai
                                <span style="color: red">*</span>
                            </label>
                            <div class="col-sm-3">
                                <div wire:ignore>
                                    <select name="waktu_selesai_e" id="waktu_selesai_e" wire:model="waktu_selesai_e" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Waktu ---</option>
                                        @foreach ($jam_selesai_e as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('waktu_selesai_e')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="keterangan_e" class="col-sm-2 col-form-label">Keterangan</span></label>
                            <div class="col-sm-10">
                                <input type="text" name="keterangan_e" id="keterangan_e" wire:model="keterangan_e" class="form-control" autocomplete="off">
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

                            <div wire:target="editWaktu" wire:loading.remove >
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="editWaktu">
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
                    dropdownParent: $('#modalFormEdit')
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
            window.addEventListener('refreshSelect2', () => {
                $('#waktu_selesai').empty();
                @this.get('jam_selesai').forEach(jam => {
                    $('#waktu_selesai').append(new Option(jam, jam));
                });
                $('#waktu_selesai').val(@this.get('waktu_selesai')).trigger('change');


                $('#waktu_selesai_e').empty();
                @this.get('jam_selesai_e').forEach(jam => {
                    $('#waktu_selesai_e').append(new Option(jam, jam));
                });
                $('#waktu_selesai_e').val(@this.get('waktu_selesai_e')).trigger('change');
            });
        </script>

        <script>
            function initModalFormEdit() {
                document.removeEventListener('showFormEdit', handleModalFormEdit);
                document.removeEventListener('closeFormEdit', handleCloseFormEdit);

                document.addEventListener('showFormEdit', handleModalFormEdit);
                document.addEventListener('closeFormEdit', handleCloseFormEdit);
            }

            function handleModalFormEdit() {
                const modalEl = document.getElementById('modalFormEdit');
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

            function handleCloseFormEdit() {
                const modalEl = document.getElementById('modalFormEdit');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                initModalFormEdit();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalFormEdit();
            });
        </script>

        <script>
            $(document).ready(function() {
                window.addEventListener('reset-select2', event => {
                    $("#waktu_mulai").val('');
                    $("#waktu_mulai").trigger('change.select2');

                    $("#waktu_selesai").val('');
                    $("#waktu_selesai").trigger('change.select2');
                });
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
                window.addEventListener('msgError', function(){
                    Swal.fire({
                        icon: 'error',
                        title: 'Proses Gagal',
                        text: 'Data tidak bisa dihapus karena digunakan di manajemen ruang',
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
                        title: '<span style=font-size:20px>' + 'Data Akan Dihapus ?' + '</span>',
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
