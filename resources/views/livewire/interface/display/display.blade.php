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
            .preview-img {
                width: 100%;
                height: 250px;
                object-fit: cover;
                border-radius: 8px;
            }
            .event-bold .fc-event-title {
                font-weight: bold !important;
                color: #fff !important;
            }
        </style>
    @endpush

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Agenda Ruang</h5>
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-agenda-tab" data-bs-toggle="pill" data-bs-target="#agenda" type="button" role="tab" aria-controls="agenda" aria-selected="true">Agenda Ruang</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-kalender-tab" data-bs-toggle="pill" data-bs-target="#kalender" type="button" role="tab" aria-controls="kalender" aria-selected="true">Kalender Ruang</button>
                                </li>
                            </ul>

                            <div class="tab-content pt-2" id="myTabContent">
                                <div class="tab-pane fade show active" id="agenda" role="tabpanel" aria-labelledby="agenda-tab">
                                    <h5 class="card-title">Agenda Ruang {{ $instansi->instansi }}
                                        <br>Bulan {{ $bulan }}
                                    </h5>
                                    <div class="table-responsive" style="width: 100%">
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr class="bg-header-table font-header-table text-center align-middle">
                                                <th scope="col">No</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Waktu</th>
                                                <th scope="col">Tempat</th>
                                                <th scope="col">Instansi Pengguna</th>
                                                <th scope="col">Acara</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Keterangan</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse ($dataBulan as $dt)
                                                    <tr>
                                                        <td style="text-align: center">{{ $loop->iteration }}.</td>
                                                        <td>
                                                            @if($dt->tanggal_mulai == $dt->tanggal_selesai)
                                                                {{ Carbon\Carbon::parse($dt->tanggal_mulai)->isoFormat("DD MMMM YYYY") }}
                                                            @else
                                                                {{ Carbon\Carbon::parse($dt->tanggal_mulai)->isoFormat("DD MMMM YYYY") . ' sd ' . Carbon\Carbon::parse($dt->tanggal_selesai)->isoFormat("DD MMMM YYYY")}}
                                                            @endif
                                                        </td>
                                                        <td style="text-align: center">
                                                            {{ Carbon\Carbon::parse($dt->waktu_mulai)->isoFormat("HH:mm") .' sd ' . Carbon\Carbon::parse($dt->waktu_selesai)->isoFormat("HH:mm") }} WIB
                                                        </td>
                                                        <td>
                                                            {{ $dt->toMasterRuang->nama_ruang }}
                                                        </td>
                                                        <td>
                                                            {{ $dt->toInstansiPemohon->instansi }}
                                                        </td>
                                                        <td>{{ $dt->acara }}</td>
                                                        <td>
                                                            @if($dt->status == 'Diajukan')
                                                                <span class="badge badge-glow bg-primary" style="font-size: 14px">Diajukan</span>
                                                            @elseif ($dt->status == 'Disetujui')
                                                                <span class="badge badge-glow bg-success" style="font-size: 14px">Disetujui</span>
                                                            @endifc
                                                        </td>
                                                        <td style="text-align: center">
                                                            @if($dt->status == 'Disetujui')
                                                                @php
                                                                    $tglSekarang = Carbon\Carbon::now()->toDateString();
                                                                    $jamSekarang = Carbon\Carbon::now()->format('H:i:s');
                                                                @endphp

                                                                @if($dt->tanggal_selesai < $tglSekarang || ($dt->tanggal_selesai == $tglSekarang && $dt->waktu_selesai < $jamSekarang))
                                                                    <span class="badge badge-glow bg-danger" style="font-size: 14px">Selesai</span>

                                                                @elseif($dt->tanggal_selesai == $tglSekarang && $dt->waktu_mulai <= $jamSekarang && $dt->waktu_selesai >= $jamSekarang)
                                                                    <span class="badge badge-glow bg-success" style="font-size: 14px">Berlangsung</span>

                                                                @else
                                                                    <span class="badge badge-glow bg-secondary" style="font-size: 14px">Belum Mulai</span>
                                                                @endif
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8">Belum Ada Data</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div wire:ignore.self class="tab-pane fade" id="kalender" role="tabpanel" aria-labelledby="kalender-tab">
                                    <div wire:ignore id="calender-ruang" class="mt-3"></div>
                                        <div  div class="row mt-3">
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
                                        <td style="width:200px">Status</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                            <span id="event-status" class="badge" style="font-size: 14px"></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:200px">Instansi Pengguna</td>
                                        <td style="width:40px; text-align: center">:</td>
                                        <td>
                                           <span id="event-instansi_pengguna"></span>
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
            let calendarInitialized = false;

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
            }

            const modalInfo = document.getElementById('ModalInfo');
            modalInfo?.addEventListener('hidden.bs.modal', function () {
                const tabTrigger = document.querySelector('#pills-kalender-tab');
                const tab = new bootstrap.Tab(tabTrigger);
                tab.show();
            });

            document.addEventListener('livewire:load', () => {
                let eventsData = @json($dataEvents);

                // untuk tab kalender
                const ruangTab = document.querySelector('button#pills-kalender-tab');
                ruangTab.addEventListener('shown.bs.tab', function () {
                    if (!calendarInitialized) {
                        initCalendar(eventsData);
                        calendarInitialized = true;
                    }
                });
            });

            document.addEventListener("livewire:navigated", () => {
                let eventsData = @json($dataEvents);
                initCalendar(eventsData);

                // untuk tab kalender
                const ruangTab = document.querySelector('button#pills-kalender-tab');
                ruangTab.addEventListener('shown.bs.tab', function () {
                    if (!calendarInitialized) {
                        initCalendar(eventsData);
                        calendarInitialized = true;
                    }
                });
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
