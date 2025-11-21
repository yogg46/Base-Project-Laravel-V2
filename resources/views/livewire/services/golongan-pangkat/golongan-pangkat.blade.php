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
        <h1>Golongan Pangkat</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Golongan Pangkat</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title card-header">Golongan Pangkat</h5>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card-title card-header row mb-3" style="font-size: 14px">
                                    <div class="col-md-2 mb-2">
                                        <div wire:loading.remove wire:click="createPage" wire:target="createPage">
                                            <button type="button" class="btn btn-primary"><i class="bi bi-collection"></i>&nbsp;Tambah</button>
                                        </div>
                                        <div wire:loading wire:target="createPage">
                                            <button type="button" class="btn btn-primary" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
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
                                            <input type="text" name="search" id="search"
                                                wire:model.live.debounce.300ms="search" class="form-control"
                                                placeholder="Golongan/Pangkat" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive text-wrap">
                                    <table class="table table-bordered responsive" style="vertical-align:middle !important">
                                        <thead>
                                            <tr class="bg-header-table font-header-table">
                                                <th scope="col">No</th>
                                                @include('livewire.services.golongan-pangkat.table-th', [
                                                'name' => 'golongan',
                                                'displayName' => 'Golongan'
                                                ])
                                                @include('livewire.services.golongan-pangkat.table-th', [
                                                'name' => 'pangkat',
                                                'displayName' => 'Pangkat'
                                                ])
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @php
                                            $number = 1;
                                            @endphp

                                            @forelse ($gols as $gol)
                                            <tr>
                                                <td>{{ $number }}</td>
                                                <td>{{ $gol->golongan }}</td>
                                                <td>{{ $gol->pangkat }}</td>
                                                <td>
                                                    <div class="btn-group mt-1">
                                                        <button type="button" class="btn btn-danger btn-sm dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            Action
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('update-golongan-pangkat', ['id' => $gol->id ]) }}"><i
                                                                        class="bi bi-pencil-fill"></i> Edit</a></li>
                                                            <li><a class="dropdown-item" href="#"
                                                                    wire:click="ConfirmDelete('{{ $gol->id }}')"
                                                                    wire:target="ConfirmDelete('{{ $gol->id }}')"><i
                                                                        class="bi bi-eraser-fill"></i> Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            @php
                                            $number++;
                                            @endphp

                                            @empty
                                            <tr style="text-align: center">
                                                <td colspan="4">Belum Ada Data</td>
                                            </tr>
                                            @endforelse

                                        </tbody>
                                    </table>
                                    <div class="row mb-3">
                                        {{ $gols->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('script')

    <script>
        $(document).ready(function() {
            @if(Session::has('msgSuksesSimpan'))
                //
                Swal.fire({
                    icon: 'success',
                    title: '{{ Session::get('msgSuksesSimpan') }}',
                    text: 'Data Berhasil Disimpan',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    timer: 2000
                });
            @endif

            window.addEventListener('msgError', function(){
                Swal.fire({
                    icon: 'error',
                    title: 'Proses Gagal',
                    text: 'Data Gagal Disimpan',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 2000
                });
            });

            window.addEventListener('msgTerpakai', function(){
                Swal.fire({
                    icon: 'warning',
                    title: 'Proses Gagal',
                    text: 'Data Golongan Telah Digunakan Pada Menu Akun Internal',
                    showConfirmButton: true,
                    allowOutsideClick: false
                    // timer: 2000
                });
            });

            window.addEventListener('msgHapus', event => {
                Swal.fire({
                    icon: 'question',
                    title: '<span style=font-size:20px>' + 'Golongan ' + event.detail[0].golongan + ' Akan Dihapus ?' + '</span>',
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

            window.addEventListener('msgSuksesHapus', function(){
                Swal.fire({
                    icon: 'info',
                    title: 'Proses Berhasil',
                    text: 'Data Berhasil Dihapus',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    timer: 2000
                });
            });
        });
    </script>

    @endpush
</div>
