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
        <h1>Data Ruang</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Data Ruang</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Data Ruang</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card-title card-header row mb-3" style="font-size: 14px">
                                    <div class="col-md-2 mb-2">
                                        <div wire:loading.remove wire:click="tambahRuang" wire:target="tambahRuang">
                                            <button type="button" class="btn btn-primary"><i
                                                    class="bi bi-collection"></i>&nbsp;Tambah Ruang</button>
                                        </div>
                                        <div wire:loading wire:target="tambahRuang">
                                            <button type="button" class="btn btn-primary" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status"
                                                    aria-hidden="true"></span>
                                                Progres...
                                            </button>
                                        </div>
                                    </div>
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

                                    <div class="col-md-6 d-flex justify-content-end">
                                        <div style="padding-right: 20px; padding-top: 10px">Cari</div>
                                        <div class="col-sm-6">
                                            <input type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Nama Ruang" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    @forelse ($dataRuang as $data)
                                        <div class="col-md-6">
                                            <div class="card mb-3">
                                                <div class="row g-0">
                                                    <div class="col-md-4 text-center">
                                                        @php
                                                            $fotoPertama = $data->toFotoRuangModels->first();
                                                        @endphp

                                                            @if($fotoPertama != null)
                                                                <img src="{{ asset('displayFileBe/' . $fotoPertama->foto) }}" class="preview-img" alt="...">
                                                            @else
                                                                <img src="{{ asset('displayFileBe/no-image/no-image.png') }}" class="preview-img" alt="Belum Ada Foto">
                                                            @endif

                                                        <div class="mt-2 mb-3">
                                                            <button wire:click="detailFoto('{{ $data->kode_ruang }}')" wire:target="detailFoto('{{ $data->kode_ruang }}')" wire:loading.remove
                                                                    type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Lihat Foto">
                                                                    <i class="bi bi-eye"></i>
                                                            </button>
                                                            <div wire:loading wire:target="detailFoto('{{ $data->kode_ruang }}')">
                                                                <button class="btn btn-outline-info btn-sm" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                                </button>
                                                            </div>

                                                            <button wire:click="editRuang('{{ $data->id }}')" wire:target="editRuang('{{ $data->id }}')" wire:loading.remove
                                                                    type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Edit">
                                                                    <i class="bi bi-pencil-fill"></i>
                                                            </button>
                                                            <div wire:loading wire:target="editRuang('{{ $data->id }}')">
                                                                <button class="btn btn-outline-primary btn-sm" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                                </button>
                                                            </div>

                                                            <button wire:click="confirmDelete('{{ $data->id }}')" wire:target="confirmDelete('{{ $data->id }}')" wire:loading.remove
                                                                    type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Hapus">
                                                                    <i class="bi bi-eraser-fill"></i>
                                                            </button>
                                                            <div wire:loading wire:target="confirmDelete('{{ $data->id }}')">
                                                                <button class="btn btn-outline-danger btn-sm" type="button" disabled>
                                                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="card-body">
                                                            <h5 class="card-title">{{ $data->nama_ruang }}</h5>
                                                            <p class="card-text">
                                                                <table>
                                                                    <tr>
                                                                        <td style="width:180px; vertical-align: top"><b>Kategori Ruang</b></td>
                                                                        <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                        <td style="vertical-align: top">{{ $data->toKategoriRuang->kategori }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width:180px; vertical-align: top"><b>Hari Operasional</b></td>
                                                                        <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                        <td style="vertical-align: top">{{ $data->toHari->deskripsi }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width:180px; vertical-align: top"><b>Waktu Operasional</b></td>
                                                                        <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                        <td style="vertical-align: top">{{ \Carbon\Carbon::parse($data->toWaktu->waktu_awal)->isoFormat('HH:mm') ?? ''}} - {{ \Carbon\Carbon::parse($data->toWaktu->waktu_akhir)->isoFormat('HH:mm') ?? '' }} WIB</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width:180px; vertical-align: top"><b>Lokasi</b></td>
                                                                        <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                        <td style="vertical-align: top">{{ $data->alamat }}</td>
                                                                    </tr>
                                                                     <tr>
                                                                        <td style="width:180px; vertical-align: top"><b>Kapasitas</b></td>
                                                                        <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                        <td style="vertical-align: top">{{ $data->kapasitas }} &nbsp; Orang</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width:180px; vertical-align: top"><b>Luas</b></td>
                                                                        <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                        <td style="vertical-align: top">{{ $data->luas }} &nbsp; m2</td>
                                                                    </tr>
                                                                </table>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <p class="card-text">
                                                        <table>
                                                            <tr>
                                                                <td style="width:150px; vertical-align: top"><b>Fasilitas</b></td>
                                                                <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                <td style="vertical-align: top">{!! $data->deskripsi !!}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width:150px; vertical-align: top"><b>Syarat & Ketentuan</b></td>
                                                                <td style="width:20px; text-align: center; vertical-align: top">:</td>
                                                                <td style="vertical-align: top">{!! $data->skb !!}</td>
                                                            </tr>
                                                        </table>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-md-12">
                                            <div class="card mb-3">
                                                <div class="row g-0">
                                                    <div class="col-md-12 text-center">
                                                        <h5 class="card-title">Data belum tersedia</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="row mb-3">
                                    {{ $dataRuang->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div wire:ignore.self class="modal fade" id="modalFormAdd" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Data Ruang</b></h5>
                    <button wire:click="hideFormAdd" type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="saveRuang" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-7">
                                <div class="row mb-3">
                                    <label for="nama_ruang" class="col-sm-3 col-form-label">Nama Ruang  <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="nama_ruang" id="nama_ruang" wire:model="nama_ruang"
                                            class="form-control" autocomplete="off">
                                        @error('nama_ruang')
                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="alamat" class="col-sm-3 col-form-label">Lokasi  <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <textarea name="alamat" id="alamat" wire:model="alamat" class="form-control"
                                            autocomplete="off" style="resize:none" rows="2"></textarea>
                                        @error('alamat')
                                        <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
                                    <div  class="col-sm-9">
                                        <div wire:ignore>
                                            <textarea name="deskripsi" id="deskripsi" wire:model="deskripsi" class="form-control" autocomplete="off" style="resize:none" rows="8"></textarea>
                                        </div>
                                        @error('deskripsi')
                                            <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="skb" class="col-sm-3 col-form-label">Syarat & Ketentuan</label>
                                    <div  class="col-sm-9">
                                        <div wire:ignore>
                                            <textarea name="skb" id="skb" wire:model="skb" class="form-control" autocomplete="off" style="resize:none" rows="8"></textarea>
                                        </div>
                                        @error('skb')
                                            <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="kapasitas" class="col-sm-3 col-form-label">Kapasitas  <span style="color: red">*</span></label>
                                    <div class="col-sm-3">
                                        <input type="text" name="kapasitas" id="kapasitas" wire:model="kapasitas" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                        @error('kapasitas')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <label for="luas" class="col-sm-2 col-form-label">Luas m2</span></label>
                                    <div class="col-sm-4">
                                        <input type="text" name="luas" id="luas" wire:model="luas" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                        @error('luas')
                                            <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="kategori_ruang" class="col-sm-3 col-form-label">Kategori Ruang  <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <div wire:ignore>
                                            <select name="kategori_ruang" id="kategori_ruang" wire:model.live="kategori_ruang"
                                                class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Kategori ---</option>
                                                @foreach ($katRuang as $ruang)
                                                    <option value="{{ $ruang->id }}">{{ $ruang->kategori }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('kategori_ruang')
                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="kategori_hari" class="col-sm-3 col-form-label">Kategori Hari  <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <div wire:ignore>
                                            <select name="kategori_hari" id="kategori_hari" wire:model.live="kategori_hari"
                                                class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Kategori ---</option>
                                                @foreach ($katHari as $hari)
                                                <option value="{{ $hari->id }}">{{ $hari->deskripsi }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('kategori_hari')
                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="kategori_waktu" class="col-sm-3 col-form-label">Kategori Waktu  <span style="color: red">*</span></label>
                                    <div class="col-sm-9">
                                        <div wire:ignore>
                                            <select name="kategori_waktu" id="kategori_waktu" wire:model.live="kategori_waktu"
                                                class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                                <option value="">--- Pilih Kategori ---</option>
                                                @foreach ($katWaktu as $waktu)
                                                <option value="{{ $waktu->id }}">{{
                                                    Carbon\Carbon::parse($waktu->waktu_awal)->isoFormat('HH:mm') }} - {{
                                                    Carbon\Carbon::parse($waktu->waktu_akhir)->isoFormat('HH:mm') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('kategori_waktu')
                                        <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="mb-3">
                                    <div wire:click.prevent="tambahInput" wire:target="tambahInput" wire:loading.remove>
                                        <button type="button" class="btn btn-primary">
                                            <i class="bi bi-collection"></i>&nbsp; Tambah Foto
                                        </button>
                                    </div>
                                    <div wire:loading wire:target="tambahInput">
                                        <button type="button" class="btn btn-primary" disabled>
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            Progres...
                                        </button>
                                    </div>
                                </div>

                                @foreach ($fotoRuang as $index => $foto)
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Upload Foto {{ $index + 1 }}</label>
                                        <div class="col-sm-7">
                                            <input type="file" wire:model="fotoRuang.{{ $index }}" class="form-control"
                                                accept=".jpg,.jpeg,.png,image/jpg,image/jpeg,image/png" autocomplete="off">
                                            <span style="font-size: 11px">*) jpg, jpeg, png -> Maksimal 512 kb</span>

                                            @error("fotoRuang.$index")
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror

                                            <div wire:loading wire:target="fotoRuang.{{ $index }}">
                                                <div class="progress mt-1">
                                                    <div class="progress-bar progress-bar-striped bg-info progress-bar-animated"
                                                        role="progressbar" style="width: 100%">
                                                        <em>Sedang Upload File...</em>
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($foto)
                                                <div class="mt-2">
                                                    <img src="{{ $foto->temporaryUrl() }}" alt="Preview" class="img-thumbnail" style="max-height: 120px">
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-sm-2 d-flex align-items-center">
                                            <div wire:click.prevent="hapusInput({{ $index }})" wire:target="hapusInput({{ $index }})" wire:loading.remove>
                                                <button type="button" class="btn btn-danger">
                                                    <i class="bi bi-eraser-fill"></i> &nbsp;Hapus
                                                </button>
                                            </div>
                                            <div wire:loading wire:target="hapusInput({{ $index }})">
                                                <button type="button" class="btn btn-danger" disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ...
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="modal-footer">
                            <div wire:click="hideFormAdd" wire:target="hideFormAdd" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i
                                        class="bi bi-arrow-bar-left"></i>&nbsp;Tutup
                                </button>
                            </div>
                            <div wire:loading wire:target="hideFormAdd">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:target="saveRuang" wire:loading.remove>
                                <button type="submit" class="btn btn-success"><i
                                        class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="saveRuang">
                                <button type="button" class="btn btn-success" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modalFormFoto" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Foto {{ $getRuang }}</b></h5>
                    <button wire:click="hideFormFoto" type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="editFoto" enctype="multipart/form-data">
                        @csrf

                         <div class="row mb-3">
                            <input type="hidden" name="idFotoEdit" id="idFotoEdit" wire:model="idFotoEdit" class="form-control" readonly>
                        </div>

                        @if ($jmlFoto < 4 )
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Upload Foto</label>
                                <div class="col-sm-4">
                                    <input type="file" wire:model="fotoDetail" class="form-control"
                                        accept=".jpg,.jpeg,.png,image/jpg,image/jpeg,image/png" autocomplete="off">
                                    <span style="font-size: 11px">*) jpg, jpeg, png -> Maksimal 512 kb</span>

                                    @error("fotoDetail")
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror

                                    {{-- Progress upload --}}
                                    <div wire:loading wire:target="fotoDetail">
                                        <small class="form-text text-muted">
                                            <div class="progress mt-1">
                                                <div class="progress-bar progress-bar-striped bg-info progress-bar-animated"
                                                    role="progressbar" style="width: 100%">
                                                    <em>Sedang Upload File...</em>
                                                </div>
                                            </div>
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <span>Preview :</span>
                                    @if ($fotoDetail)
                                        <div class="mt-2">
                                            <img src="{{ $fotoDetail->temporaryUrl() }}" alt="Preview" class="img-thumbnail" style="max-height: 120px;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="modal-footer">
                                <div wire:click="hideFormFoto" wire:target="hideFormFoto" wire:loading.remove>
                                    <button type="button" class="btn btn-secondary"><i
                                            class="bi bi-arrow-bar-left"></i>&nbsp;Tutup
                                    </button>
                                </div>
                                <div wire:loading wire:target="hideFormFoto">
                                    <button type="button" class="btn btn-secondary" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>

                                <div wire:target="editFoto" wire:loading.remove>
                                    <button type="submit" class="btn btn-success"><i
                                            class="bi bi-save"></i>&nbsp;Simpan</button>
                                </div>
                                <div wire:loading wire:target="editFoto">
                                    <button type="button" class="btn btn-success" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        Progres...
                                    </button>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-3">
                            @forelse ($getFoto as $ft)
                                <div class="col-md-3 mb-3">
                                        <img src="{{ asset('displayFileBe/' . $ft->foto) }}" class="preview-img-upload" alt="...">

                                    <div class="mt-3 text-center">
                                        <button wire:click="deleteFoto('{{ $ft->id }}')" wire:target="deleteFoto('{{ $ft->id }}')" wire:loading.remove
                                                type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Hapus">
                                                <i class="bi bi-eraser-fill"></i>
                                        </button>
                                        <div wire:loading wire:target="deleteFoto('{{ $ft->id }}')">
                                            <button class="btn btn-outline-danger btn-sm" type="button" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h4>Belum Ada Data</h4>
                            @endforelse

                            <h6>*) Maksimal 4 Foto Ruang</h6>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modalFormEdit" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0c5896">
                    <h5 class="modal-title" style="color: white"><b>Edit Ruang {{ $getRuang }}</b></h5>
                    <button wire:click="hideFormEdit" type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="post" wire:submit.prevent="editSaveRuang" enctype="multipart/form-data">
                        @csrf

                         <div class="row mb-3">
                            <input type="hidden" name="idRuang" id="idRuang" wire:model="idRuang" class="form-control" readonly>
                        </div>

                        <div class="row mb-3">
                            <label for="nama_ruang_e" class="col-sm-2 col-form-label">Nama Ruang  <span style="color: red">*</span></label>
                            <div class="col-sm-10">
                                <input type="text" name="nama_ruang_e" id="nama_ruang_e" wire:model="nama_ruang_e"
                                    class="form-control" autocomplete="off">
                                @error('nama_ruang_e')
                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="alamat_e" class="col-sm-2 col-form-label">Lokasi  <span style="color: red">*</span></label>
                            <div class="col-sm-10">
                                <textarea name="alamat_e" id="alamat_e" wire:model="alamat_e" class="form-control"
                                    autocomplete="off" style="resize:none" rows="2"></textarea>
                                @error('alamat_e')
                                <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="deskripsi_e" class="col-sm-2 col-form-label">Deskripsi</label>
                            <div  class="col-sm-10">
                                <div wire:ignore>
                                    <textarea name="deskripsi_e" id="deskripsi_e" wire:model="deskripsi_e" class="form-control" autocomplete="off" style="resize:none" rows="8"></textarea>
                                </div>
                                @error('deskripsi_e')
                                    <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="skb_e" class="col-sm-2 col-form-label">Syarat & Ketentuan</label>
                            <div  class="col-sm-10">
                                <div wire:ignore>
                                    <textarea name="skb_e" id="skb_e" wire:model="skb_e" class="form-control" autocomplete="off" style="resize:none" rows="8"></textarea>
                                </div>
                                @error('skb_e')
                                    <span style="color: #e25a67;; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kapasitas_e" class="col-sm-2 col-form-label">Kapasitas  <span style="color: red">*</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="kapasitas_e" id="kapasitas_e" wire:model="kapasitas_e" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                @error('kapasitas_e')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                            <label for="luas_e" class="col-sm-2 col-form-label">Luas m2</span></label>
                            <div class="col-sm-4">
                                <input type="text" name="luas_e" id="luas_e" wire:model="luas_e" class="form-control" autocomplete="off" onkeypress="return hanyaAngka(event)">
                                @error('luas_e')
                                    <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="kategori_ruang_e" class="col-sm-2 col-form-label">Kategori Ruang  <span style="color: red">*</span></label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="kategori_ruang_e" id="kategori_ruang_e" wire:model.live="kategori_ruang_e"
                                        class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Kategori ---</option>
                                        @foreach ($katRuang as $ruang)
                                            <option value="{{ $ruang->id }}">{{ $ruang->kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kategori_ruang_e')
                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kategori_hari_e" class="col-sm-2 col-form-label">Kategori Hari  <span style="color: red">*</span></label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="kategori_hari_e" id="kategori_hari_e" wire:model.live="kategori_hari_e"
                                        class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Kategori ---</option>
                                        @foreach ($katHari as $hari)
                                        <option value="{{ $hari->id }}">{{ $hari->deskripsi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kategori_hari_e')
                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kategori_waktu_e" class="col-sm-2 col-form-label">Kategori Waktu  <span style="color: red">*</span></label>
                            <div class="col-sm-10">
                                <div wire:ignore>
                                    <select name="kategori_waktu_e" id="kategori_waktu_e" wire:model.live="kategori_waktu_e"
                                        class="form-select2" aria-label="Default select example" style="width:100%" onchange="handleSelect2Change(this)">
                                        <option value="">--- Pilih Kategori ---</option>
                                        @foreach ($katWaktu as $waktu)
                                        <option value="{{ $waktu->id }}">{{
                                            Carbon\Carbon::parse($waktu->waktu_awal)->isoFormat('HH:mm') }} - {{
                                            Carbon\Carbon::parse($waktu->waktu_akhir)->isoFormat('HH:mm') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kategori_waktu_e')
                                <span style="color: #e25a67; font-size:14px">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="modal-footer">
                            <div wire:click="hideFormEdit" wire:target="hideFormEdit" wire:loading.remove>
                                <button type="button" class="btn btn-secondary"><i
                                        class="bi bi-arrow-bar-left"></i>&nbsp;Tutup
                                </button>
                            </div>
                            <div wire:loading wire:target="hideFormEdit">
                                <button type="button" class="btn btn-secondary" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Progres...
                                </button>
                            </div>

                            <div wire:target="editSaveRuang" wire:loading.remove>
                                <button type="submit" class="btn btn-success" onclick="syncSummernote()"><i class="bi bi-save"></i>&nbsp;Simpan</button>
                            </div>
                            <div wire:loading wire:target="editSaveRuang">
                                <button type="button" class="btn btn-success" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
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
            // function initSelect2Modal() {
            //     $('.form-select2').select2({
            //         placeholder: '--- Pilihan ---',
            //         allowClear: true,
            //         dropdownParent: $('#modalFormAdd')
            //     });
            // }

            // banyak modal
            function initSelect2Modal() {
                $('.form-select2').each(function () {
                    $(this).select2({
                        placeholder: '--- Pilihan ---',
                        allowClear: true,
                        dropdownParent: $(this).closest('.modal')
                    });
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
            // Form Add Ruangan
            function initModalFormAdd() {
                document.removeEventListener('showFormAdd', handleShowModalFormAdd);
                document.removeEventListener('closeFormAdd', handleCloseModalFormAdd);
                document.addEventListener('showFormAdd', handleShowModalFormAdd);
                document.addEventListener('closeFormAdd', handleCloseModalFormAdd);
            }
            function handleShowModalFormAdd() {
                const modalEl = document.getElementById('modalFormAdd');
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
            function handleCloseModalFormAdd() {
                const modalEl = document.getElementById('modalFormAdd');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            // Foto
            function initModalFoto() {
                document.removeEventListener('showFormFoto', handleShowModalFoto);
                document.removeEventListener('closeFormFoto', handleCloseModalFoto);
                document.addEventListener('showFormFoto', handleShowModalFoto);
                document.addEventListener('closeFormFoto', handleCloseModalFoto);
            }
            function handleShowModalFoto() {
                const modalEl = document.getElementById('modalFormFoto');
                if (modalEl) {
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    // modalEl.addEventListener(
                    //     'shown.bs.modal',
                    //     () => {
                    //         setTimeout(() => {
                    //             if (typeof initSelect2Modal === "function") {
                    //                 initSelect2Modal();
                    //             }
                    //         }, 200);
                    //     },
                    //     { once: true }
                    // );
                }
            }
            function handleCloseModalFoto() {
                const modalEl = document.getElementById('modalFormFoto');
                if (modalEl) {
                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                        initSelect2();
                    }
                }
            }

            // Edit ruang
            function initModalEdit() {
                document.removeEventListener('showFormEdit', handleShowModalEdit);
                document.removeEventListener('closeFormEdit', handleCloseModalEdit);
                document.addEventListener('showFormEdit', handleShowModalEdit);
                document.addEventListener('closeFormEdit', handleCloseModalEdit);
            }
            function handleShowModalEdit() {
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
            function handleCloseModalEdit() {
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
                initModalFormAdd();
                initModalFoto();
                initModalEdit();
            });

            document.addEventListener('livewire:navigated', () => {
                initModalFormAdd();
                initModalFoto();
                initModalEdit();
            });
        </script>

        {{-- summernote modal add --}}
        <script>
            function initSummernoteDeskripsi() {
                if ( $('#deskripsi').next('.note-editor').length) {
                     $('#deskripsi').summernote('destroy');
                }
                $('#deskripsi').summernote({
                    placeholder: 'Deskripsi Singkat',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        // ['view', ['fullscreen', 'codeview', 'help']],
                        ['fontname', ['fontname']],
                        ['height', ['height']]

                    ],
                    lineHeights: ['1.0', '1.5','2.0', '3.0', '4.0', '5.0'],
                    tabsize: 2,
                    height: 200,
                    minHeight: 200,
                    maxHeight: 300,
                    width : 'auto',
                    minWidth : 350,
                    maxWidth : 'auto',
                    focus: false,
                    disableDragAndDrop: true,
                    codeviewFilter: false,
                    codeviewIframeFilter: true,
                    callbacks: {
                        onChange: function(e) {
                            @this.set('deskripsi', e);
                        },
                        onImageUpload: function(files) {
                            for (let i = 0; i < files.length; i++) {
                                compressImage(files[i], function(compressedFile) {
                                    uploadImageToEditor(compressedFile);
                                });
                            }
                        },
                    }
                });
            }
            function compressImage(file, callback) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function(event) {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = function() {

                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        const maxWidth = 800;
                        const scaleSize = maxWidth / img.width;
                        const height = img.height * scaleSize;

                        canvas.width = maxWidth;
                        canvas.height = height;

                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                        let outputType = file.type;
                        let quality = (outputType === 'image/png') ? 1.0 : 0.7;

                        canvas.toBlob(function(blob) {
                            callback(blob);
                        }, outputType, quality);
                    };
                };
            }
            function uploadImageToEditor(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#deskripsi').summernote('insertImage', e.target.result);
                };
                reader.readAsDataURL(file);
            }

            document.addEventListener('livewire:init', function () {
                initSummernoteDeskripsi();
            });

            document.addEventListener('livewire:navigated', function () {
                setTimeout(() => {
                    initSummernoteDeskripsi();
                }, 200);
            });
        </script>

        <script>
            function initSummernoteSkb() {
                if ( $('#skb').next('.note-editor').length) {
                     $('#skb').summernote('destroy');
                }
                $('#skb').summernote({
                    placeholder: 'Syarat & Ketentuan',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        // ['view', ['fullscreen', 'codeview', 'help']],
                        ['fontname', ['fontname']],
                        ['height', ['height']]

                    ],
                    lineHeights: ['1.0', '1.5','2.0', '3.0', '4.0', '5.0'],
                    tabsize: 2,
                    height: 200,
                    minHeight: 200,
                    maxHeight: 300,
                    width : 'auto',
                    minWidth : 350,
                    maxWidth : 'auto',
                    focus: false,
                    disableDragAndDrop: true,
                    codeviewFilter: false,
                    codeviewIframeFilter: true,
                    callbacks: {
                        onChange: function(e) {
                            @this.set('skb', e);
                        },
                        onImageUpload: function(files) {
                            for (let i = 0; i < files.length; i++) {
                                compressImage(files[i], function(compressedFile) {
                                    uploadImageToEditor(compressedFile);
                                });
                            }
                        },
                    }
                });
            }
            function compressImage(file, callback) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function(event) {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = function() {

                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        const maxWidth = 800;
                        const scaleSize = maxWidth / img.width;
                        const height = img.height * scaleSize;

                        canvas.width = maxWidth;
                        canvas.height = height;

                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                        let outputType = file.type;
                        let quality = (outputType === 'image/png') ? 1.0 : 0.7;

                        canvas.toBlob(function(blob) {
                            callback(blob);
                        }, outputType, quality);
                    };
                };
            }
            function uploadImageToEditor(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#skb').summernote('insertImage', e.target.result);
                };
                reader.readAsDataURL(file);
            }

            document.addEventListener('livewire:init', function () {
                initSummernoteSkb();
            });

            document.addEventListener('livewire:navigated', function () {
                setTimeout(() => {
                    initSummernoteSkb();
                }, 200);
            });
        </script>

        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('reset-summernote', () => {
                    if ($('#deskripsi').next('.note-editor').length) {
                        $('#deskripsi').summernote('reset');
                    }
                });
                Livewire.on('reset-summernote', () => {
                    if ($('#skb').next('.note-editor').length) {
                        $('#skb').summernote('reset');
                    }
                });
            });
        </script>


        {{-- summernote edit in modal --}}
        <script>
            function initSummernoteDeskripsiEdit() {
                if ($('#deskripsi_e').next('.note-editor').length) {
                    $('#deskripsi_e').summernote('destroy');
                }
                $('#deskripsi_e').summernote({
                    placeholder: 'Deskripsi Singkat',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['fontname', ['fontname']],
                        ['height', ['height']]
                    ],
                    tabsize: 2,
                    height: 200,
                    minHeight: 200,
                    maxHeight: 300,
                    focus: false,
                    disableDragAndDrop: true,
                    codeviewFilter: false,
                    codeviewIframeFilter: true,
                    callbacks: {
                        onChange: function(contents) {
                           @this.set('deskripsi_e', contents || '');
                        }
                    }
                });
            }
            function compressImage(file, callback) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function(event) {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        const maxWidth = 800;
                        const scaleSize = maxWidth / img.width;
                        const height = img.height * scaleSize;

                        canvas.width = maxWidth;
                        canvas.height = height;
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                        let outputType = file.type;
                        let quality = (outputType === 'image/png') ? 1.0 : 0.7;

                        canvas.toBlob(function(blob) {
                            callback(blob);
                        }, outputType, quality);
                    };
                };
            }
            function uploadImageToEditor(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#deskripsi_e').summernote('insertImage', e.target.result);
                };
                reader.readAsDataURL(file);
            }

            document.addEventListener('livewire:init', function () {
                initSummernoteDeskripsiEdit();
            });

            document.addEventListener('livewire:navigated', function () {
                Livewire.on('load-summernote-content', (data) => {
                    setTimeout(() => {
                        $('#deskripsi_e').summernote('code', data.content ?? '');
                    }, 200);
                });
            });

            $('#modalFormEdit').on('shown.bs.modal', function () {
                initSummernoteDeskripsiEdit();
            });

            $('#modalFormEdit').on('hidden.bs.modal', function () {
                if ($('#deskripsi_e').next('.note-editor').length) {
                    $('#deskripsi_e').summernote('destroy');
                }
            });

            function syncSummernote() {
                let content = $('#deskripsi_e').summernote('code');
                @this.set('deskripsi_e', content || '');
            }
        </script>

          <script>
            function initSummernoteSkbEdit() {
                if ($('#skb_e').next('.note-editor').length) {
                    $('#skb_e').summernote('destroy');
                }
                $('#skb_e').summernote({
                    placeholder: 'Syarat & Ketentuan',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['fontname', ['fontname']],
                        ['height', ['height']]
                    ],
                    tabsize: 2,
                    height: 200,
                    minHeight: 200,
                    maxHeight: 300,
                    focus: false,
                    disableDragAndDrop: true,
                    codeviewFilter: false,
                    codeviewIframeFilter: true,
                    callbacks: {
                        onChange: function(contents) {
                           @this.set('skb_e', contents || '');
                        }
                    }
                });
            }
            function compressImage(file, callback) {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function(event) {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        const maxWidth = 800;
                        const scaleSize = maxWidth / img.width;
                        const height = img.height * scaleSize;

                        canvas.width = maxWidth;
                        canvas.height = height;
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                        let outputType = file.type;
                        let quality = (outputType === 'image/png') ? 1.0 : 0.7;

                        canvas.toBlob(function(blob) {
                            callback(blob);
                        }, outputType, quality);
                    };
                };
            }
            function uploadImageToEditor(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#skb_e').summernote('insertImage', e.target.result);
                };
                reader.readAsDataURL(file);
            }

            document.addEventListener('livewire:init', function () {
                initSummernoteSkbEdit();
            });

            document.addEventListener('livewire:navigated', function () {
                Livewire.on('load-summernote-skb-e', (data) => {
                    setTimeout(() => {
                        $('#skb_e').summernote('code', data.content ?? '');
                    }, 200);
                });
            });

            $('#modalFormEdit').on('shown.bs.modal', function () {
                initSummernoteSkbEdit();
            });

            $('#modalFormEdit').on('hidden.bs.modal', function () {
                if ($('#skb_e').next('.note-editor').length) {
                    $('#skb_e').summernote('destroy');
                }
            });

            function syncSummernote() {
                let content = $('#skb_e').summernote('code');
                @this.set('skb_e', content || '');
            }
        </script>

        <script>
            $(document).ready(function() {
                window.addEventListener('reset-select2', event => {
                    $("#kategori_ruang").val('');
                    $("#kategori_ruang").trigger('change.select2');

                    $("#kategori_hari").val('');
                    $("#kategori_hari").trigger('change.select2');

                    $("#kategori_waktu").val('');
                    $("#kategori_waktu").trigger('change.select2');
                });

                document.addEventListener('livewire:init', () => {
                    Livewire.on('reset-file-preview', () => {
                        document.querySelectorAll('input[type="file"]').forEach(input => {
                            input.value = '';
                        });
                    });
                });
            })
        </script>


        <script>
            function hanyaAngka(event) {
                var angka = (event.which) ? event.which : event.keyCode
                if (angka != 46 && angka > 31 && (angka < 48 || angka > 57))
                    return false;
                return true;
            }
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
                        icon: 'success',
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
                        title: '<span style=font-size:20px>' + 'Ruang ' + event.detail[0].ruang + ' Akan Dihapus ?' + '</span>',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Hapus !',
                        cancelButtonText: 'Batal'

                    }).then((result) => {
                        if (result.isConfirmed) {
                            @this.call('HapusData', event.detail[0].id);
                        }
                    })
                });

                window.addEventListener('msgMaksimalFoto',function(){
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: 'Maksimal upload 4 file',
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        // timer: 2000
                    });
                });
            });
        </script>
    @endpush
</div>
