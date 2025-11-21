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
        <h1>Dibatalkan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dibatalkan</li>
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

                                            @include('livewire.services.approval.tabel-dibatalkan', [
                                                'name' => 'status',
                                                'displayName' => 'Status'
                                            ])
                                            <th scope="col" class="px-4 py-3">Pemohon</th>
                                            @include('livewire.services.approval.tabel-dibatalkan', [
                                                'name' => 'tanggal_mulai',
                                                'displayName' => 'Tanggal'
                                            ])
                                            @include('livewire.services.approval.tabel-dibatalkan', [
                                                'name' => 'pangkat',
                                                'displayName' => 'Waktu'
                                            ])
                                            @include('livewire.services.approval.tabel-dibatalkan', [
                                                'name' => 'telp',
                                                'displayName' => 'Acara'
                                            ])
                                            <th scope="col" class="px-4 py-3">Ruang</th>
                                            <th scope="col" class="px-4 py-3">Ket. Tambahan</th>
                                            <th scope="col" class="px-4 py-3">Catatan Pengelola</th>
                                            <th scope="col" class="px-4 py-3">Keterangan Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data as $dt)
                                            <tr>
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
                                                    <i class="bi bi-phone"></i> {{ decrypted::decrypted($dt->toPegawai->telp) }}<br>
                                                    Kode Booking : <strong>{{ $dt->kode_booking }}</strong>
                                                </td>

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
                                                <td>
                                                     {{ $dt->jawaban_ket_tambahan }}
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
</div>
