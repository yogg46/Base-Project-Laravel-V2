<div>
    @push('style')
        <style>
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
                        <h5 class="card-title card-header">Dashboard</h5>
                        <div class="row mt-3">
                            <span>Selamat Datang {{ ucwords(strtolower(\decrypted::decrypted(Auth::user()->user_name))) }}</span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3">
                        <a href="{{ route('diajukan') }}">
                            <div class="card">
                                <div class="card-body">
                                    @php
                                        $diajukan = $dataDiajukan->first();
                                    @endphp
                                    <h5 class="card-title">Belum Disetujui</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="ps-3">
                                            <h3>{{ $jmlDiajukan }}</h3>
                                            @if(isset($diajukan->status))
                                                <span class="text-muted small pt-2 ps-1">Status {{ $diajukan->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3">
                        <a href="{{ route('disetujui') }}">
                            <div class="card">
                                <div class="card-body">
                                    @php
                                        $disetujui = $dataDisetujui->first();
                                    @endphp
                                    <h5 class="card-title">Disetujui</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="ps-3">
                                            <h3>{{ $jmlDisetujui }}</h3>
                                            @if(isset($disetujui->status))
                                                <span class="text-muted small pt-2 ps-1">Status {{ $disetujui->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3">
                        <a href="{{ route('ditolak') }}">
                            <div class="card">
                                <div class="card-body">
                                    @php
                                        $ditolak = $dataDitolak->first();
                                    @endphp
                                    <h5 class="card-title">Ditolak</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="ps-3">
                                            <h3>{{ $jmlDitolak }}</h3>
                                            @if(isset($ditolak->status))
                                                <span class="text-muted small pt-2 ps-1">Status {{ $ditolak->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-3">
                        <a href="{{ route('dibatalkan') }}">
                            <div class="card">
                                <div class="card-body">
                                    @php
                                        $dibatalkan = $dataDibatalkan->first();
                                    @endphp
                                    <h5 class="card-title">Dibatalkan</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="ps-3">
                                            <h3>{{ $jmlDibatalkan }}</h3>
                                            @if(isset($dibatalkan->status))
                                                <span class="text-muted small pt-2 ps-1">Status {{ $dibatalkan->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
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
                                        <td style="width:200px">Telp</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                           <span id="event-telp"></span>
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
                        $('#event-telp').html(info.event.extendedProps.telp);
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
