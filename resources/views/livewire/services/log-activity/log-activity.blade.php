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
        <h1>Log Activity</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Log Activity</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Log Activity</h5>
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
                            <div style="padding-right: 20px; padding-top: 10px">Cari</div>
                            <div class="col-sm-5">
                                <input  type="text" name="search" id="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Search" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped table-bordered responsive" style="vertical-align:middle !important">
                            <thead>
                                <tr class="bg-header-table font-header-table" style="text-align: center; vertical-align:middle !important">
                                    <th scope="col" class="px-4 py-3">No</th>
                                    @include('livewire.services.log-activity.table-th', [
                                        'name' => 'subject',
                                        'displayName' => 'Subject'
                                    ])
                                    @include('livewire.services.log-activity.table-th', [
                                        'name' => 'method',
                                        'displayName' => 'Method',
                                        'th1' => 'URL'
                                    ])
                                    @include('livewire.services.log-activity.table-th', [
                                        'name' => 'aksi',
                                        'displayName' => 'Aksi'
                                    ])
                                    @include('livewire.services.log-activity.table-th', [
                                        'name' => 'keterangan',
                                        'displayName' => 'Keterangan'
                                    ])
                                    @include('livewire.services.log-activity.table-th', [
                                        'name' => 'updated_at',
                                        'displayName' => 'Tanggal',
                                        'th1' => 'User',
                                        'th2' => 'IP'
                                    ])
                                    @include('livewire.services.log-activity.table-th', [
                                        'name' => 'agent',
                                        'displayName' => 'Agent'
                                    ])
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $number = 1;
                                @endphp
                                @forelse ($Logs as $index => $Log)
                                <tr style="vertical-align: top">
                                    <td>{{ $number }}</td>
                                    <td class="text-nowrap">
                                        @if ($Log->subject == 'Create')
                                            <span class="mb-1 badge bg-dark">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Update')
                                            <span class="mb-1 badge bg-dark">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Delete')
                                            <span class="mb-1 badge bg-dark">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Read')
                                            <span class="mb-1 badge bg-dark">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Login')
                                            <span class="mb-1 badge rounded-pill bg-success">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Logout')
                                            <span class="mb-1 badge rounded-pill bg-success">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Gagal Login')
                                            <span class="mb-1 badge rounded-pill bg-danger">{{ strtoupper($Log->subject) }}</span>
                                        @elseif($Log->subject == 'Session Expired')
                                            <span class="mb-1 badge rounded-pill bg-warning">{{ strtoupper($Log->subject) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <p>
                                            <b>{{ $Log->method }}</b>
                                        </p>
                                        <span style="color:blue">{{ $Log->url }}</span>
                                    </td>
                                    <td>{{ $Log->aksi }}</td>
                                    <td class="text-nowrap">{!! $Log->keterangan !!}</td>
                                    <td>
                                        {{ $Log->user }}
                                        <br>{{ \Carbon\Carbon::parse($Log->updated_at)->isoFormat('DD-MM-YYYY H:mm:ss') }}
                                        <br>{{ $Log->ip }}
                                    </td>
                                    <td class="text-danger text-nowrap">{{ $Log->agent }}</td>
                                </tr>
                                @php
                                    $number++;
                                @endphp
                                @empty
                                <tr>
                                    <td colspan="7" style="text-align: center">Belum Ada Data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="row mb-3">
                            {{ $Logs->links() }}
                        </div>
                        <div class="row mb-3">
                            <p>
                                {{-- Menampilkan <strong>{{ $Logs->firstItem() }}</strong>–<strong>{{ $Logs->lastItem() }}</strong>
                                dari total <strong>{{ $Logs->total() }}</strong> data --}}
                                Total <strong>{{ $Logs->total() }}</strong> data
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
