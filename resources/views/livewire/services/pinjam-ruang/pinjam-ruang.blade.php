<div>
    @push('style')
        <style>
            .preview-img {
                width: 100%;
                height: 250px;
                object-fit: cover;
                border-radius: 8px;
            }

            .preview-img-upload {
                width: 100%;
                height: 350px;
                object-fit: cover;
                border-radius: 8px;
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
                        <h5 class="card-title card-header">Booking</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <form class="form-horizontal" method="post">
                                    @csrf

                                    <div class="row mt-3">
                                        <label for="pilih_ruang" class="col-sm-2 col-form-label"><i class="bi bi-geo"></i> Pilih Ruang  <span style="color: red">*</span></label>
                                        <div class="col-sm-10">
                                            <div wire:ignore>
                                                <select name="pilih_ruang" id="pilih_ruang" wire:model.live="pilih_ruang"
                                                    class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                    <option value="">--- Pilihan ---</option>
                                                    @foreach ($ruang as $val)
                                                        <option value="{{ $val->id }}">{{ $val->nama_ruang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('pilih_ruang')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    @if($pilih_ruang)
                                        <div class="row mt-3">
                                            <div class="col-md-4">
                                                @forelse($foto as $f)
                                                <div class="mb-2">
                                                     <img src="{{ asset('displayFileBe/' . $f) }}" class="preview-img" alt="Foto Ruang">
                                                </div>

                                                @empty
                                                    <img src="{{ asset('displayFileBe/' . 'no-image/no-image.png') }}" class="preview-img" alt="Foto Ruang">
                                                @endforelse
                                            </div>

                                            <div class="col-md-8">
                                                {{-- <h5 class="card-title"><storng>{{ $nama_ruang }}</storng></h5> --}}
                                                <h5 class="card-title card-header" style="background: #0c5896; color:white; padding-left: 10px"><storng>{{ $nama_ruang }}</storng></h5>
                                                <br>
                                                <a href={{ route('booking', ['id' => $fId]) }} type="button" class="btn btn-primary" wire:click="clearSelect" wire:loading.remove><i class="bi bi-building"></i>&nbsp;Booking</a>
                                                <div wire:loading wire:target="clearSelect">
                                                    <button type="button" class="btn btn-primary" disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                            aria-hidden="true"></span>
                                                        Progres...
                                                    </button>
                                                </div>

                                                <div class="row mt-3 card-body">
                                                    <table>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Kategori Ruang</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{{ $kategori_ruang }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Hari Operasional</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{{ $kategori_hari }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Waktu Operasional</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{{ \Carbon\Carbon::parse($kategori_waktu_awal)->isoFormat('HH:mm') ?? ''}} - {{ \Carbon\Carbon::parse($kategori_waktu_akhir)->isoFormat('HH:mm') ?? '' }} WIB</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Lokasi</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{{ $lokasi }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Kapasitas</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{{ $kapasitas }} &nbsp;Orang</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Luas</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{{ $luas }} &nbsp;m2</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Fasilitas</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{!! $deskripsi !!}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width:180px; vertical-align: top"><b>Syarat & Ketentuan</b></td>
                                                            <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                            <td style="vertical-align: top">{!! $skb !!}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
            $(document).ready(function() {
                window.addEventListener('reset-select2', event => {
                    $("#pilih_ruang").val('');
                    $("#pilih_ruang").trigger('change.select2');
                });
            });
        </script>


    @endpush
</div>
