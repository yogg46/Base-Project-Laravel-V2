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
        <h1>Approval</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Approval</li>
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
                                            @include('livewire.services.approval.tabel-diajukan', [
                                                'name' => 'status',
                                                'displayName' => 'Status'
                                            ])
                                            <th scope="col" class="px-4 py-3">Pemohon</th>
                                            @include('livewire.services.approval.tabel-diajukan', [
                                                'name' => 'kode_booking',
                                                'displayName' => 'Kode Booking'
                                            ])
                                            @include('livewire.services.approval.tabel-diajukan', [
                                                'name' => 'tanggal_mulai',
                                                'displayName' => 'Tanggal'
                                            ])
                                            @include('livewire.services.approval.tabel-diajukan', [
                                                'name' => 'pangkat',
                                                'displayName' => 'Waktu'
                                            ])
                                            @include('livewire.services.approval.tabel-diajukan', [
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
                                                    @if(Auth::user()->roles == 2 || Auth::user()->roles == 7)
                                                        <button wire:click="aksi('{{ $dt->id }}')" wire:target="aksi('{{ $dt->id }}')" wire:loading.remove type="button" class="btn btn-outline-danger btn-sm mb-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Proses">
                                                            <i class="bi bi-recycle"></i>
                                                        </button>
                                                        <div wire:loading wire:target="aksi('{{ $dt->id }}')">
                                                            <button class="btn btn-outline-danger btn-sm mb-1" type="button" disabled>
                                                                <span class="spinner-border spinner-border-sm" role="status"
                                                                    aria-hidden="true"></span>
                                                                <span class="visually-hidden">Loading...</span>
                                                            </button>
                                                        </div>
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
                                                <td style="width: 30%">
                                                    {{ $dt->toInstansiPemohon->instansi }}<br>
                                                    <i class="bi bi-person-circle"></i> {{ decrypted::decrypted($dt->toPegawai->nama) }}<br>
                                                    <i class="bi bi-phone"></i> {{ decrypted::decrypted($dt->toPegawai->telp) }}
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
                                                <td style="width: 20%">{{ $dt->acara }}</td>
                                                <td class="text-nowrap" style="width: 20%">{{ $dt->toMasterRuang->nama_ruang }}</td>
                                                <td>
                                                    {{ $dt->ket_tambahan }}
                                                </td>
                                                <td class="text-wrap">{{ $dt->keterangan_status }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" style="text-align: center">Belum Ada Data Pengguna</td>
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
                    <h5 class="modal-title" style="color: white"><b>Detail Permohonan</b></h5>
                    <button wire:click="HideModalProses" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="saveSetuju">
                        @csrf

                        <table class="table table-striped table-bordered" style="vertical-align: middle !important">
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Kode Booking</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $kode_booking_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Nama Ruang</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $ruang_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Lokasi</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $lokasi_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Tanggal</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $tanggal_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Waktu</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $waktu_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Acara</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $acara_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Jumlah Peserta</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $jml_peserta_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Instansi Pemohon</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $instansi_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Pemohon</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $pemohon_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Catatan Pemohon</td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">{{ $catatan_v }}</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top"></td>
                                <td style="border: 1px solid transparent; vertical-align: top"></td>
                                <td style="border: 1px solid transparent; vertical-align: top"></td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">Status Permohonan <span style="color: #e25a67; font-size:14px">*</span></td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">
                                    <div wire:ignore>
                                        <select name="status_permohonan" id="status_permohonan" wire:model.live="status_permohonan" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                            <option value="">--- Pilih ---</option>
                                            <option value="Disetujui">Disetujui</option>
                                            <option value="Ditolak">Ditolak</option>
                                        </select>
                                    </div>
                                    @error('status_permohonan')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                    @enderror
                                </td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid transparent; width: 30%; vertical-align: top">
                                    @if($status_permohonan == 'Ditolak')
                                        Catatan Penolakan <span style="color: #e25a67; font-size:14px">*</span>
                                    @elseif($status_permohonan == 'Disetujui')
                                        Catatan Disetujui
                                    @else
                                        Catatan
                                    @endif
                                </td>
                                <td style="border: 1px solid transparent; vertical-align: top">:</td>
                                <td style="border: 1px solid transparent; vertical-align: top">
                                    <textarea name="keterangan" id="keterangan" wire:model="keterangan" class="form-control" autocomplete="off" style="resize:none" rows="2"></textarea>
                                    @error('keterangan')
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

                            <div wire:loading.remove wire:target="saveSetuju">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i>&nbsp;Approve
                                </button>
                            </div>
                            <div wire:loading wire:target="saveSetuju">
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

            // satu modal
            function initSelect2Modal() {
                $('.form-select2').select2({
                    placeholder: '--- Pilihan ---',
                    allowClear: true,
                    dropdownParent: $('#ModalProses') // ✅ sesuai ID modal
                });
            }

            // banyak modal
            // function initSelect2Modal() {
            //     $('.form-select2').each(function () {
            //         $(this).select2({
            //             placeholder: '--- Pilihan ---',
            //             allowClear: true,
            //             dropdownParent: $(this).closest('.modal')
            //         });
            //     });
            // }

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

            document.addEventListener('DOMContentLoaded', () => {
                initModalShowProses();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalShowProses();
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
            });
        </script>
    @endpush
</div>
