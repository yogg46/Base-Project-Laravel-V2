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

            /* Charts */
            *{
            font-family:
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                Roboto,
                Helvetica,
                Arial,
                "Apple Color Emoji",
                "Segoe UI Emoji",
                "Segoe UI Symbol",
                sans-serif;
            }

            .highcharts-figure,
            .highcharts-data-table table {
                min-width: 310px;
                max-width: 1400px;
                margin: 1em auto;
            }

            #container {
                height: 400px;
            }

            .highcharts-data-table table {
                font-family: Verdana, sans-serif;
                border-collapse: collapse;
                border: 1px solid var(--highcharts-neutral-color-10, #e6e6e6);
                margin: 10px auto;
                text-align: center;
                width: 100%;
                max-width: 500px;
            }

            .highcharts-data-table caption {
                padding: 1em 0;
                font-size: 1.2em;
                color: var(--highcharts-neutral-color-60, #666);
            }

            .highcharts-data-table th {
                font-weight: 600;
                padding: 0.5em;
            }

            .highcharts-data-table td,
            .highcharts-data-table th,
            .highcharts-data-table caption {
                padding: 0.5em;
            }

            .highcharts-data-table thead tr,
            .highcharts-data-table tbody tr:nth-child(even) {
                background: var(--highcharts-neutral-color-3, #f7f7f7);
            }

            .highcharts-description {
                margin: 0.3rem 10px;
            }

            @media (prefers-color-scheme: dark) {
                body {
                    background-color: #141414;
                    color: #ddd;
                }
                a {
                    color: #2caffe;
                }
            }
        </style>
    @endpush

    <div class="pagetitle">
        <h1>Ruang Sering Digunakan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Ruang Sering Digunakan</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title card-header">Ruang Sering Digunakan</h5>
                    <div class="row mt-3">
                        <div class="card-body">
                            <table class="table table-striped table-bordered" style="min-width: 1000px; vertical-align: middle !important">
                                <thead>
                                    <tr class="bg-header-table font-header-table text-center align-middle">
                                        <th>No</th>
                                        <th>Nama Ruang</th>
                                        <th>Jumlah Pemakaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $dt)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}.</td>
                                            <td>{{ $dt->nama_ruang }}</td>
                                            <td class="text-end">{{ $dt->to_pinjam_ruang_count }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row col-md-12">
                        <figure class="highcharts-figure">
                            <div id="container"></div>
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script src="{{ asset('support/charts/code/highcharts.js') }}"></script>
        <script src="{{ asset('support/charts/code/modules/data.js') }}"></script>
        <script src="{{ asset('support/charts/code/modules/drilldown.js') }}"></script>
        <script src="{{ asset('support/charts/code/modules/exporting.js') }}"></script>
        <script src="{{ asset('support/charts/code/modules/export-data.js') }}"></script>
        <script src="{{ asset('support/charts/code/modules/accessibility.js') }}"></script>
        <script src="{{ asset('support/charts/code/themes/adaptive.js') }}"></script>

        <script>
            Highcharts.chart('container', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Grafik Pemakaian Ruang <br>{{ $instansi->instansi }}'
                },
                xAxis: {
                    type: 'category'
                },
                yAxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    series: {
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true,
                            useHTML: true,
                            format: '{point.y}'
                            // format: '<b>{point.name}</b>: {point.y}'
                        }
                    }
                },
                tooltip: {
                    useHTML: true,
                    headerFormat: '',
                    pointFormat: '<b>{point.name}</b><br>Jumlah Pemakaian : {point.y} kali'
                },
                series: [{
                    name: 'Pemakaian',
                    colorByPoint: true,
                    data: @json(
                        $data->map(function ($val) {
                            return [
                                'name' => $val->nama_ruang,
                                'y'    => $val->to_pinjam_ruang_count,
                            ];
                        })
                    )
                }]
            });
        </script>
    @endpush
</div>
