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
            .event-bold .fc-event-title {
                font-weight: bold !important;
                color: #fff !important;
            }
        </style>
    @endpush

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Dashboard User</h5>
                        <div class="row mt-3">
                            <span>Selamat Datang {{ $dataPegawai->toPegawaiModels->gelar_depan != null ? $dataPegawai->toPegawaiModels->gelar_depan : null }} {{ ucwords(strtolower(\decrypted::decrypted($dataPegawai->toPegawaiModels->nama))) }} {{ $dataPegawai->toPegawaiModels->gelar_belakang != null ? ', ' . $dataPegawai->toPegawaiModels->gelar_belakang : null }}</span>
                        </div>
                    </div>
                </div>

                {{-- <div class="row">
                    <div class="col-lg-3">
                        <a href="{{ route('history-pinjam-ruang') }}">
                            <div class="card">
                                <div class="card-body">
                                    @php
                                        $dataPinjam = $dataPinjamRuang->first();
                                    @endphp
                                    <h5 class="card-title">Belum Disetujui</h5>
                                    <div class="d-flex align-items-center">
                                        @if($dataPinjam)
                                            <div class="ps-3">
                                                <h3>{{ $jmlNotif }}</h3>
                                                <span class="text-muted small pt-2 ps-1">Status {{ $dataPinjam->status }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div> --}}

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title card-header mb-3">Diajukan Belum Disetujui
                                    <i class="bi bi-bell" style="font-size: 18px"></i>
                                </h5>
                                <div class="table-responsive" style="width: 100%">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr class="bg-header-table font-header-table text-center align-middle">
                                            <th scope="col">No</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Acara</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($dataPinjamRuang as $dt)
                                                <tr>
                                                    <td style="text-align: center">{{ $loop->iteration }}.</td>
                                                    <td>
                                                        @if($dt->tanggal_mulai == $dt->tanggal_selesai)
                                                            {{ Carbon\Carbon::parse($dt->tanggal_mulai)->isoFormat("DD MMMM YYYY") }}
                                                        @else
                                                            {{ Carbon\Carbon::parse($dt->tanggal_mulai)->isoFormat("DD MMMM YYYY") . ' sd ' . Carbon\Carbon::parse($dt->tanggal_selesai)->isoFormat("DD MMMM YYYY")}}
                                                        @endif
                                                        <br>
                                                        {{ Carbon\Carbon::parse($dt->waktu_mulai)->isoFormat("HH:mm") .' sd ' . Carbon\Carbon::parse($dt->waktu_selesai)->isoFormat("HH:mm") }} WIB
                                                    </td>
                                                    <td>{{ $dt->acara }}</td>
                                                    <td style="text-align: center">

                                                        @if($dt->status == 'Diajukan')
                                                            <span class="badge badge-glow bg-primary" style="font-size: 14px"> {{ $dt->status }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4">Belum Ada Data</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <a href="{{ route('history-pinjam-ruang') }}">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title card-header mb-3">Ditolak
                                    <i class="bi bi-bell" style="font-size: 18px"></i>
                                </h5>
                                <div class="table-responsive" style="width: 100%">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr class="bg-header-table font-header-table text-center align-middle">
                                            <th scope="col">No</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Acara</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                           @forelse ($dataTolak as $dtTolak)
                                                <tr>
                                                    <td style="text-align: center">{{ $loop->iteration }}.</td>
                                                    <td>
                                                        @if($dtTolak->tanggal_mulai == $dtTolak->tanggal_selesai)
                                                            {{ Carbon\Carbon::parse($dtTolak->tanggal_mulai)->isoFormat("DD MMMM YYYY") }}
                                                        @else
                                                            {{ Carbon\Carbon::parse($dtTolak->tanggal_mulai)->isoFormat("DD MMMM YYYY") . ' sd ' . Carbon\Carbon::parse($dtTolak->tanggal_selesai)->isoFormat("DD MMMM YYYY")}}
                                                        @endif
                                                        <br>
                                                        {{ Carbon\Carbon::parse($dtTolak->waktu_mulai)->isoFormat("HH:mm") .' sd ' . Carbon\Carbon::parse($dtTolak->waktu_selesai)->isoFormat("HH:mm") }} WIB

                                                    </td>
                                                    <td>{{ $dtTolak->acara }}</td>
                                                    <td style="text-align: center">

                                                        @if($dtTolak->status == 'Ditolak')
                                                            <span class="badge badge-glow bg-danger" style="font-size: 14px"> {{ $dtTolak->status }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4">Belum Ada Data</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <a href="{{ route('ditolak') }}">Lihat Detail</a>
                                    <br>
                                    Note : Notifikasi akan hilang setelah melewati tanggal pinjam ruang
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div wire:ignore id="calender-ruang" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="card-body pb-0">
                        <h6 class="text-start mb-1">Keterangan Warna :</h6>
                        <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-primary" style="font-size: 14px">Diajukan</span>
                        </div>
                        <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-success" style="font-size: 14px">Disetujui</span>
                        </div>
                        {{-- <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-danger" style="font-size: 14px">Ditolak</span>
                        </div>
                        <div class="calendar-events-filter mb-1">
                            <span class="badge badge-glow bg-warning" style="font-size: 14px">Dibatalkan</span>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self class="modal fade" id="ModalInfo" tabindex="-1" data-bs-backdrop="true" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content" style="box-shadow: 0px 1px 1px">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b> Detail Acara </b></h5>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="card-body">
                            <div class="table-responsive text-wrap">
                                <table class="table">
                                    <tr>
                                        <td style="width:200px">Nama Ruang</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-nama_ruang"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Lokasi Ruang</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-lokasi_ruang"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Nama Acara</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-acara"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Tanggal</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-tanggal"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Waktu</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span>
                                                <span id="event-waktu"></span> WIB
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Peserta</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-jml"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Instansi Pengguna</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                           <span id="event-instansi_pengguna"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Pemohon</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                           <span id="event-pemohon"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Status</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-status" class="badge" style="font-size: 14px"></span>
                                            {{-- <span class="badge badge-glow bg-warning" style="font-size: 15px"><span id="event-status"></span></span> --}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Verifikator</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                           <span id="event-validator"></span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-center py-3">
                    <button wire:click="HideModalInfo" wire:target="HideModalInfo" wire:loading.remove type="button" class="btn btn-secondary" style="width: 150px">
                        Tutup
                    </button>
                    <button wire:loading wire:target="HideModalInfo" type="button" class="btn btn-secondary" style="width: 150px" disabled>
                        <span class="spinner-border spinner-border-sm" role="status"
                            aria-hidden="true"></span>
                        Progres...
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('script')
            {{-- Full Calendar --}}
        <script>
            let calendar;

            function initCalendar(eventsData) {
                const calendarEl = document.getElementById('calender-ruang');
                if (!calendarEl) return;

                if (calendar) {
                    calendar.destroy();
                }

                calendar = new FullCalendar.Calendar(calendarEl, {
                    buttonText: {
                        today: "Hari Ini",
                        month: "Bulan",
                        list: "Agenda"
                    },

                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,listWeek'
                    },

                    height: 700,
                    contentHeight: 600,
                    aspectRatio: 1.8,
                    // initialView: 'dayGridMonth',
                    locale: 'id',
                    firstDay: 1,
                    selectable: true,
                    displayEventTime: false,
                    events: eventsData,

                    eventClick: function(info) {
                        $('#event-title').html(info.event.title);
                        $('#event-start').html(info.event.start);
                        $('#event-end').html(info.event.end);
                        $('#event-nama_ruang').html(info.event.extendedProps.ruang);
                        $('#event-acara').html(info.event.extendedProps.acara);
                        $('#event-jml').html(info.event.extendedProps.jumlah);
                        $('#event-instansi_pengguna').html(info.event.extendedProps.instansi_pengguna);
                        $('#event-lokasi_ruang').html(info.event.extendedProps.lokasi_ruang);
                        $('#event-pemohon').html(info.event.extendedProps.pemohon);
                        $('#event-validator').html(info.event.extendedProps.validator || 'Belum Diverifikasi');


                        $('#event-status').text(info.event.extendedProps.status);
                        //rubah status jadi huruf kecil
                        let status = info.event.extendedProps.status.toLowerCase();
                        $('#event-status').removeClass('badge-success badge-primary');

                        // Ganti warna sesuai status
                        if (status === 'disetujui') {
                            $('#event-status').addClass('badge bg-success');
                        } else if (status === 'diajukan') {
                            $('#event-status').addClass('badge bg-primary');
                        }

                        function formatTanggal(tgl) {
                            let d = new Date(tgl);
                            return d.toLocaleDateString('id-ID', {
                                day: '2-digit',
                                month: 'long',
                                year: 'numeric'
                            });
                        }

                        var tgl_awal  = info.event.extendedProps.tanggal_mulai;
                        var tgl_akhir = info.event.extendedProps.tanggal_selesai;
                        let tgl_display = (tgl_awal === tgl_akhir) ? formatTanggal(tgl_awal) : formatTanggal(tgl_awal) + ' - ' + formatTanggal(tgl_akhir);
                        $('#event-tanggal').html(tgl_display);

                        function formatWaktu(wkt) {
                            let d = new Date("1970-01-01T" + wkt);
                            let jam   = String(d.getHours()).padStart(2, '0');
                            let menit = String(d.getMinutes()).padStart(2, '0');
                            return `${jam}:${menit}`;
                        }

                        var waktu_awal  = info.event.extendedProps.waktu_mulai;
                        var waktu_akhir = info.event.extendedProps.waktu_selesai;
                        let wkt_display = formatWaktu(waktu_awal) + ' - ' + formatWaktu(waktu_akhir);
                        $('#event-waktu').html(wkt_display);
                        $('#ModalInfo').modal('show');
                    }
                });

                calendar.render();

                // window.addEventListener('refreshCalendar', () => {
                //     calendar.removeAllEvents();
                //     @this.call('loadDataEvent', @this.sentId).then(events => {
                //         events.forEach(ev => calendar.addEvent(ev));
                //     });
                // });
            }

            document.addEventListener("livewire:navigated", () => {
                let eventsData = @json($dataEvents);
                initCalendar(eventsData);
            });

        </script>

        <script>
            $(document).ready(function() {
                window.addEventListener('CLoseModalInfo', event => {
                    $("#ModalInfo").modal('hide');
                });
            });
        </script>
    @endpush
</div>
