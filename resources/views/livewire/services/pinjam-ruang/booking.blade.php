<div>
    @push('style')
        <style>
            .fc-daygrid-event .fc-event-title {
                font-weight: bold !important;
            }
            .fc-daygrid-event .fc-event-title {
                color: white !important;
            }
            .event-bold .fc-event-title {
                font-weight: bold !important;
                color: #fff !important;
            }
        </style>
    @endpush

    <div class="pagetitle">
        <h1>Booking</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Booking</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                              <h5 class="card-title card-header m-0"><strong>{{ $nama_ruang }}</strong></h5>

                            <a wire:navigate href={{ route('pinjam-ruang') }} type="button" class="btn btn-primary" wire:click="backPage" wire:loading.remove><i class="bi bi-arrow-left-circle"></i>&nbsp;Kembali</a>
                            <div wire:loading wire:target="backPage">
                                <button type="button" class="btn btn-primary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <form class="form-horizontal" method="post" wire:submit.prevent="saveBooking">
                                    @csrf

                                    <div class="row mt-3">
                                        <div class="col-md-7">
                                            <div wire:ignore id="calender-ruang"></div>
                                        </div>

                                        <div class="col-md-5">
                                            <div class="row mb-3">
                                                <label for="tgl_mulai" class="col-md-3 col-form-label">Tanggal
                                                    <span style="color: red">*</span>
                                                </label>

                                                <div class="col">
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                                        @if($mnj_hari == 1)
                                                            <input type="text" name="tgl_pinjam" wire:model = "tgl_pinjam" id="tgl_pinjam_satu" placeholder="Pilih Rentang Tanggal" class="form-control">
                                                        @elseif($mnj_hari == 2)
                                                            <input type="text" name="tgl_pinjam" wire:model = "tgl_pinjam" id="tgl_pinjam_dua" placeholder="Pilih Rentang Tanggal" class="form-control">
                                                        @elseif($mnj_hari == 3)
                                                            <input type="text" name="tgl_pinjam" wire:model = "tgl_pinjam" id="tgl_pinjam_tiga" placeholder="Pilih Rentang Tanggal" class="form-control">
                                                        @endif
                                                    </div>
                                                    @error('tgl_pinjam')
                                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                    <input type="hidden" name="tanggal_mulai" id="tanggal_mulai" wire:model="tanggal_mulai">
                                                    <input type="hidden" name="tanggal_selesai" id="tanggal_selesai" wire:model="tanggal_selesai">
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-3">
                                                <label for="wkt_mulai" class="col-form-label">Waktu  <span style="color: red">*</span></label>
                                                </div>
                                                <div class="col-4">
                                                    <div wire:ignore>
                                                        <select name="wkt_mulai" id="wkt_mulai" wire:model.live="wkt_mulai" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                            <option value="">--- Pilihan ---</option>
                                                            @foreach($jam_mulai as $item)
                                                                <option value="{{ $item }}">{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('wkt_mulai')
                                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-1 d-flex align-items-center">sd</div>
                                                <div class="col-4">
                                                    <div wire:ignore>
                                                        <select name="wkt_selesai" id="wkt_selesai" wire:model.live="wkt_selesai" class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                            <option value="">--- Pilihan ---</option>
                                                            @foreach($jam_selesai as $item)
                                                                <option value="{{ $item }}">{{ $item }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('wkt_selesai')
                                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label for="acara" class="col-sm-3 col-form-label">Acara  <span style="color: red">*</span></label>
                                                <div class="col-sm-9">
                                                    <textarea name="acara" id="acara" wire:model="acara" class="form-control"
                                                        autocomplete="off" style="resize:none" rows="2"></textarea>
                                                    @error('acara')
                                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label for="jml_peserta" class="col-sm-3 col-form-label">Peserta <span style="color: red">*</span></label>
                                                <div class="col-sm-9">
                                                    <div class="input-group">
                                                        <input type="text" name="jml_peserta" id="jml_peserta"
                                                            wire:model="jml_peserta"
                                                            class="form-control"
                                                            autocomplete="off"
                                                            onkeypress="return hanyaAngka(event)">
                                                        <span class="input-group-text">Orang</span>
                                                    </div>
                                                    <span style="color: #4556e8; font-size:14px; font-style: italic">Kapasitas {{ $kapasitas }} Orang</span><br>

                                                    @error('jml_peserta')
                                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label for="catatan" class="col-sm-3 col-form-label">Catatan</label>
                                                <div class="col-sm-9">
                                                    <textarea name="catatan" id="catatan" wire:model="catatan" class="form-control"
                                                        autocomplete="off" style="resize:none" rows="2"></textarea>
                                                    @error('catatan')
                                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label for="persetujuan" class="col-sm-3 col-form-label">Persetujuan <span style="color: red">*</span></label>
                                                <div class="col-sm-9">
                                                    <label class="block">
                                                        <input type="checkbox" name="persetujuan" id="persetujuan" wire:model.live="persetujuan">
                                                        Saya memahami dan menyetujui syarat serta ketentuan penggunaan layanan
                                                    </label>
                                                    @error('persetujuan')
                                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            @if($persetujuan == 'true')
                                                <div class="modal-footer">
                                                    <div wire:target="saveBooking" wire:loading.remove>
                                                        <button type="submit" class="btn btn-success"><i
                                                                class="bi bi-save"></i>&nbsp;Simpan</button>
                                                    </div>
                                                    <div wire:loading wire:target="saveBooking">
                                                        <button type="button" class="btn btn-success" disabled>
                                                            <span class="spinner-border spinner-border-sm" role="status"
                                                                aria-hidden="true"></span>
                                                            Progres...
                                                        </button>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="modal-footer">
                                                    <div>
                                                        <button type="submit" class="btn btn-success" disabled><i class="bi bi-save"></i>&nbsp;Simpan</button>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="row mt-3">
                                                 <label for="persetujuan" class="col-sm-3 col-form-label">
                                                    <span style="color: #e25a67; font-size:16px">*</span> <span style="font-style: italic"> Wajib Diisi</span></label>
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
                                </form>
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

                    height: 650,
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

                window.addEventListener('refreshCalendar', () => {
                    calendar.removeAllEvents();
                    @this.call('loadDataEvent', @this.sentId).then(events => {
                        events.forEach(ev => calendar.addEvent(ev));
                    });
                });
            }

            document.addEventListener("livewire:navigated", () => {
                let eventsData = @json($dataEvents);
                initCalendar(eventsData);
            });

        </script>

        <script>
            let hariLibur = @json($hariLibur);
            function formatDateDMY(date) {
                let d = String(date.getDate()).padStart(2, '0');
                let m = String(date.getMonth() + 1).padStart(2, '0');
                let y = date.getFullYear();
                return `${d}-${m}-${y}`;
            }

            let fpSatu, fpDua, fpTiga;

            function initFlatRangeSatu() {
                let el = document.getElementById("tgl_pinjam_satu");
                if (!el) return;

                if (fpSatu) fpSatu.destroy();

                fpSatu = flatpickr(el, {
                    mode: "range",
                    dateFormat: "d-m-Y",
                    minDate: "today",
                    locale: "id",
                    onClose: function(selectedDates, dateStr, instance) {
                        if (selectedDates.length === 2) {
                            let startDate = instance.formatDate(selectedDates[0], "Y-m-d");
                            let endDate   = instance.formatDate(selectedDates[1], "Y-m-d");

                            document.getElementById("tanggal_mulai").value = startDate;
                            document.getElementById("tanggal_selesai").value = endDate;

                            document.getElementById("tanggal_mulai").dispatchEvent(new Event("input"));
                            document.getElementById("tanggal_selesai").dispatchEvent(new Event("input"));
                        }
                    },
                    disable: [
                        function (date) { return date.getDay() === 0 || date.getDay() === 6; },
                        function (date) { return hariLibur.includes(formatDateDMY(date)); }
                    ],
                    onChange: function () { fpSatu.input.dispatchEvent(new Event("input")); }
                });
            }

            function initFlatRangeDua() {
                let el = document.getElementById("tgl_pinjam_dua");
                if (!el) return;

                if (fpDua) fpDua.destroy();

                fpDua = flatpickr(el, {
                    mode: "range",
                    dateFormat: "d-m-Y",
                    minDate: "today",
                    locale: "id",
                    onClose: function(selectedDates, dateStr, instance) {
                        if (selectedDates.length === 2) {
                            let startDate = instance.formatDate(selectedDates[0], "Y-m-d");
                            let endDate   = instance.formatDate(selectedDates[1], "Y-m-d");

                            document.getElementById("tanggal_mulai").value = startDate;
                            document.getElementById("tanggal_selesai").value = endDate;

                            document.getElementById("tanggal_mulai").dispatchEvent(new Event("input"));
                            document.getElementById("tanggal_selesai").dispatchEvent(new Event("input"));
                        }
                    },
                    disable: [
                        function (date) { return date.getDay() === 0; },
                        function (date) { return hariLibur.includes(formatDateDMY(date)); }
                    ],
                    onChange: function () { fpDua.input.dispatchEvent(new Event("input")); }
                });
            }

            function initFlatRangeTiga() {
                let el = document.getElementById("tgl_pinjam_tiga");
                if (!el) return;

                if (fpTiga) fpTiga.destroy();

                fpTiga = flatpickr(el, {
                    mode: "range",
                    dateFormat: "d-m-Y",
                    minDate: "today",
                    locale: "id",
                    onClose: function(selectedDates, dateStr, instance) {
                        if (selectedDates.length === 2) {
                            let startDate = instance.formatDate(selectedDates[0], "Y-m-d");
                            let endDate   = instance.formatDate(selectedDates[1], "Y-m-d");

                            document.getElementById("tanggal_mulai").value = startDate;
                            document.getElementById("tanggal_selesai").value = endDate;

                            document.getElementById("tanggal_mulai").dispatchEvent(new Event("input"));
                            document.getElementById("tanggal_selesai").dispatchEvent(new Event("input"));
                        }
                    },
                    onChange: function () { fpTiga.input.dispatchEvent(new Event("input")); }
                });
            }

            Livewire.on('reset-flatpickr', () => {
                if (fpSatu) fpSatu.clear();
                if (fpDua) fpDua.clear();
                if (fpTiga) fpTiga.clear();

                document.getElementById("tanggal_mulai").value = '';
                document.getElementById("tanggal_selesai").value = '';
                document.getElementById("tanggal_mulai").dispatchEvent(new Event("input"));
                document.getElementById("tanggal_selesai").dispatchEvent(new Event("input"));
            });

           document.addEventListener("DOMContentLoaded", () => {
                initFlatRangeSatu();
                initFlatRangeDua();
                initFlatRangeTiga();
            });

            document.addEventListener("livewire:init", () => {
                initFlatRangeSatu();
                initFlatRangeDua();
                initFlatRangeTiga();
            });

            document.addEventListener("livewire:navigated", () => {
                setTimeout(initFlatRangeSatu, 100);
                setTimeout(initFlatRangeDua, 100);
                setTimeout(initFlatRangeTiga, 100);
            });
        </script>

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

            function handleSelect2Change(element) {
                var id = ($(element).attr('id'));
                var selectedValue = $(element).val();
                @this.set(id,selectedValue)
            }

            document.addEventListener('livewire:init', function() {
                initSelect2();
            });
            document.addEventListener('livewire:navigated', function() {
                 setTimeout(() => {
                    initSelect2();
                }, 200);
            });
        </script>

        <script>
            window.addEventListener('refreshSelect2', () => {
                $('#wkt_selesai').empty();
                @this.get('jam_selesai').forEach(jam => {
                    $('#wkt_selesai').append(new Option(jam, jam));
                });
                $('#wkt_selesai').val(@this.get('wkt_selesai')).trigger('change');
            });

            window.addEventListener('resetSelect2', event => {
                $("#wkt_mulai").val('');
                $("#wkt_mulai").trigger('change.select2');

                $("#wkt_selesai").val('');
                $("#wkt_selesai").trigger('change.select2');
            });
        </script>

        <script>
            $(document).ready(function() {
                window.addEventListener('msgSuksesSimpan', function(){
                    Swal.fire({
                        icon: 'success',
                        title: 'Proses Berhasil',
                        text: 'Data Berhasil Disimpan',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 3000
                    });
                    // setTimeout(() => {
                    //     window.location.reload();
                    // }, 3000);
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
                        title: 'Informasi',
                        text: 'Waktu selesai harus > waktu mulai',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
                    });
                });

                window.addEventListener('msgCekKapasitas', function(){
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: 'Jumlah peserta melebihi kapasitas',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
                    });
                });

                window.addEventListener('msgBentrok', function(){
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: 'Jadwal yang anda pilih sudah terpakai',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
                    });
                });

                window.addEventListener('CLoseModalInfo', event => {
                    $("#ModalInfo").modal('hide');
                });
            });
        </script>

        <script>
            function hanyaAngka(event) {
                var angka = (event.which) ? event.which : event.keyCode
                if (angka != 46 && angka > 31 && (angka < 48 || angka > 57))
                    return false;
                return true;
            }
        </script>

    @endpush
</div>
