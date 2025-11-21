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
        <h1>History Booking</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">History Booking</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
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
                                        <input type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Acara" autocomplete="off" style="font-size: 14px; color:#012970">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                <table class="table table-striped table-bordered" style="min-width: 1000px; vertical-align: middle !important">
                                    <thead>
                                        <tr class="bg-header-table font-header-table text-center align-middle">
                                            <th scope="col" class="px-4 py-3">Aksi</th>
                                            @include('livewire.services.pinjam-ruang.header-tb-history', [
                                                'name' => 'status',
                                                'displayName' => 'Status'
                                            ])
                                            @include('livewire.services.pinjam-ruang.header-tb-history', [
                                                'name' => 'kode_booking',
                                                'displayName' => 'Kode Booking'
                                            ])
                                            @include('livewire.services.pinjam-ruang.header-tb-history', [
                                                'name' => 'tanggal_mulai',
                                                'displayName' => 'Tanggal'
                                            ])
                                            @include('livewire.services.pinjam-ruang.header-tb-history', [
                                                'name' => 'pangkat',
                                                'displayName' => 'Waktu'
                                            ])
                                            @include('livewire.services.pinjam-ruang.header-tb-history', [
                                                'name' => 'telp',
                                                'displayName' => 'Acara'
                                            ])
                                            <th scope="col" class="px-4 py-3">Ruang</th>
                                            <th scope="col" class="px-4 py-3">Ket. Tambahan</th>
                                            <th scope="col" class="px-4 py-3">Keterangan Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data as $dt)
                                            <tr>
                                                <td class="text-nowrap" style="text-align: center">

                                                    @php
                                                        $waktuMulai = Carbon\Carbon::parse($dt->tanggal_mulai . ' ' . $dt->waktu_mulai);
                                                        $sekarang   = Carbon\Carbon::now();
                                                    @endphp

                                                    @if($dt->user_input == Auth::user()->id)
                                                        @if(($dt->status == 'Diajukan' || $dt->status == 'Disetujui') && $sekarang->lessThan($waktuMulai))
                                                            <button wire:click="batal('{{ $dt->id }}')" wire:target="batal('{{ $dt->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Batal">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                            <div wire:loading wire:target="batal('{{ $dt->id }}')">
                                                                <button class="btn btn-outline-danger btn-sm mb-1" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                                        aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </button>
                                                            </div>
                                                        @endif

                                                        @if($dt->status == 'Disetujui')
                                                            @if($dt->fk_id_instansi_user_input != $dt->id_instansi_ruang)
                                                                @if($dt->notif_pengguna == 2 )
                                                                    <button wire:click="uploadsurat('{{ $dt->id }}')" wire:target="uploadsurat('{{ $dt->id }}')" wire:loading.remove type="button" class="btn btn-outline-primary btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Upload Surat">
                                                                        <i class="bi bi-upload"></i>
                                                                    </button>
                                                                    <div wire:loading wire:target="uploadsurat('{{ $dt->id }}')">
                                                                        <button class="btn btn-outline-primary btn-sm mb-1" type="button" disabled>
                                                                            <span class="spinner-border spinner-border-sm" role="status"
                                                                                aria-hidden="true"></span>
                                                                            <span class="visually-hidden">Loading...</span>
                                                                        </button>
                                                                    </div>
                                                                @endif
                                                            @endif
                                                        @endif

                                                        @if($dt->file_surat != null)
                                                            <button wire:click="lihatsurat('{{ $dt->id }}')" wire:target="lihatsurat('{{ $dt->id }}')" wire:loading.remove type="button" class="btn btn-outline-success btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Lihat Surat">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <div wire:loading wire:target="lihatsurat('{{ $dt->id }}')">
                                                                <button class="btn btn-outline-primary btn-sm mb-1" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                                        aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Loading...</span>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($dt->status == 'Diajukan')
                                                        <span class="badge badge-glow bg-warning" style="font-size: 12px">{{ $dt->status }}</span>
                                                    @elseif($dt->status == 'Disetujui')
                                                        <span class="badge badge-glow bg-success" style="font-size: 12px">{{ $dt->status }}</span>
                                                    @elseif($dt->status == 'Ditolak')
                                                        <span class="badge badge-glow bg-danger" style="font-size: 12px">{{ $dt->status }}</span>
                                                    @elseif($dt->status == 'Dibatalkan')
                                                        <span class="badge badge-glow bg-primary" style="font-size: 12px">{{ $dt->status }}</span>
                                                    @endif
                                                </td>
                                                <td style="text-align: center">{{ $dt->kode_booking }}</td>
                                                <td class="text-nowrap">
                                                    @if($dt->tanggal_mulai == $dt->tanggal_selesai)
                                                        {{ Carbon\Carbon::parse($dt->tanggal_mulai)->isoFormat("DD MMMM YYYY") }}
                                                    @else
                                                        {{ Carbon\Carbon::parse($dt->tanggal_mulai)->isoFormat("DD MMMM YYYY") . ' sd ' . Carbon\Carbon::parse($dt->tanggal_selesai)->isoFormat("DD MMMM YYYY")}}
                                                    @endif
                                                </td>
                                                <td class="text-nowrap">{{ Carbon\Carbon::parse($dt->waktu_mulai)->isoFormat("HH:mm") .' sd ' . Carbon\Carbon::parse($dt->waktu_selesai)->isoFormat("HH:mm") }} WIB</td>
                                                <td>{{ $dt->acara }}</td>
                                                <td class="text-nowrap">{{ $dt->toMasterRuang->nama_ruang }}<br>{{ $dt->toInstansi->instansi }}</td>
                                                <td>
                                                    {{ $dt->ket_tambahan }}
                                                    <p style="font-style: italic; color:#0c5896; text-indent: -20px; margin-left: 20px;">
                                                        {{ $dt->jawaban_ket_tamabahan }}
                                                    </p>
                                                </td>
                                                <td class="text-wrap">{{ $dt->keterangan_status }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" style="text-align: center">Belum Ada Data Pengguna</td>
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
        </div>
    </section>

    <div wire:ignore.self class="modal fade" id="ModalProses" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Pembatalan</b></h5>
                    <button wire:click="HideModalProses" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="saveBatal">
                        @csrf

                        <table class="table table-striped table-bordered" style="vertical-align: middle !important">
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">
                                    Alasan Pembatalan  <span style="color: #e25a67; font-size:14px">*</span>
                                </td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">
                                    <textarea name="keterangan_pembatalan" id="keterangan_pembatalan" wire:model="keterangan_pembatalan" class="form-control" autocomplete="off" style="resize:none" rows="2"></textarea>
                                    @error('keterangan_pembatalan')
                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                    @enderror
                                </td>
                            </tr>
                        </table>

                        <div class="modal-footer">
                            <div wire:click ="HideModalProses" wire:target="HideModalProses" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalProses">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:loading.remove wire:target="saveBatal">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i>&nbsp;Batalkan
                                </button>
                            </div>
                            <div wire:loading wire:target="saveBatal">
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

    <div wire:ignore.self class="modal fade" id="ModalUpload" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Form Upload Surat</b></h5>
                    <button wire:click="HideModalUpload" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="saveUpload" enctype="multipart/form-data">
                        @csrf

                        <table class="table table-striped table-bordered" style="vertical-align: middle !important">
                            <tr>
                                <td style="border: 1px solid transparent; width: 20%; vertical-align: top">
                                    Upload Surat  <span style="color: #e25a67; font-size:14px">*</span>
                                </td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">
                                    <div x-data="{ pdfUrl: null }">
                                        <input type="file" id="fileSurat" name="fileSurat" wire:model="fileSurat" accept=".pdf,application/pdf" class="form-control" @change="pdfUrl = URL.createObjectURL($event.target.files[0])">
                                        <span style="font-size: 11px">*) Hanya file PDF (maksimal 512 KB)</span>

                                         @error('fileSurat')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                        <div wire:loading wire:target="fileSurat">
                                            <div class="progress mt-1">
                                                <div class="progress-bar progress-bar-striped bg-info progress-bar-animated"
                                                    role="progressbar" style="width: 100%">
                                                    <em>Sedang Upload File...</em>
                                                </div>
                                            </div>
                                        </div>
                                        <template x-if="pdfUrl">
                                            <div class="mt-3">
                                                 <iframe :key="pdfUrl" :src="pdfUrl" width="100%" height="500px"></iframe>
                                            </div>
                                        </template>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <div class="modal-footer">
                            <div wire:click ="HideModalUpload" wire:target="HideModalUpload" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalUpload">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:loading.remove wire:target="saveUpload">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i>&nbsp;Upload
                                </button>
                            </div>
                            <div wire:loading wire:target="saveUpload">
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

    <div wire:ignore.self class="modal fade" id="ModalSurat" tabindex="" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Lihat Surat</b></h5>
                    <button wire:click="HideModalSurat" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="saveUpload" enctype="multipart/form-data">
                        @csrf
                            @if($viewSurat != null)
                                <iframe src="{{ asset('displayFileBe/' . $viewSurat) }}" class="preview-img" alt="..." width="100%" height="600px"></iframe>
                            @endif

                        <div class="modal-footer">
                            <div wire:click ="HideModalSurat" wire:target="HideModalSurat" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i class="bi bi-arrow-bar-left"></i>&nbsp;Tutup</button>
                            </div>
                            <div wire:loading wire:target="HideModalSurat">
                                <button type="button" class="btn btn-secondary" disabled>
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
            //For Modal Proses
            function initModalShowProses() {
                document.removeEventListener('showFormProses', handleShowModalProses);
                document.addEventListener('showFormProses', handleShowModalProses);

                document.removeEventListener('closeFormProses', handleCloseModalProses);
                document.addEventListener('closeFormProses', handleCloseModalProses);
            }

            function handleShowModalProses() {
                const modalEl = document.getElementById('ModalProses');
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
            function handleCloseModalProses() {
                const modalEl = document.getElementById('ModalProses');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }
            //end modal proses

            //For Modal Upload
            function initModalShowUpload() {
                document.removeEventListener('showFormUpload', handleShowModalUpload);
                document.addEventListener('showFormUpload', handleShowModalUpload);

                document.removeEventListener('closeFormUpload', handleCloseModalUpload);
                document.addEventListener('closeFormUpload', handleCloseModalUpload);
            }

            function handleShowModalUpload() {
                const modalEl = document.getElementById('ModalUpload');
                if (modalEl) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                }
            }

            function handleCloseModalUpload() {
                const modalEl = document.getElementById('ModalUpload');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                         setTimeout(() => {
                            location.reload();
                        }, 300);
                    }
                }
            }
            //end modal upload

            //For Modal Lihat Surat
            function initModalShowSurat() {
                document.removeEventListener('showFormSurat', handleShowModalSurat);
                document.addEventListener('showFormSurat', handleShowModalSurat);

                document.removeEventListener('closeFormSurat', handleCloseModalSurat);
                document.addEventListener('closeFormSurat', handleCloseModalSurat);
            }

            function handleShowModalSurat() {
                const modalEl = document.getElementById('ModalSurat');
                if (modalEl) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                }
            }

            function handleCloseModalSurat() {
                const modalEl = document.getElementById('ModalSurat');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                         setTimeout(() => {
                            location.reload();
                        }, 300);
                    }
                }
            }
            //end modal Lihat Surat

            document.addEventListener('DOMContentLoaded', () => {
                initModalShowProses();
                initModalShowUpload();
                initModalShowSurat();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalShowProses();
                initModalShowUpload();
                initModalShowSurat();
            });
        </script>

        <script>
            $(document).ready(function() {
                window.addEventListener('msgSuksesSimpan', function(){
                    Swal.fire({
                        icon: 'success',
                        title: 'Proses Berhasil',
                        text: 'Pinjam Ruang Berhasil Dibatalkan',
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
    @endpush
</div>
