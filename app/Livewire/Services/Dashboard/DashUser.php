<?php

namespace App\Livewire\Services\Dashboard;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Helpers\EncryptionTrait;

use App\Models\User;
use App\Models\Services\PegawaiModels;
use App\Models\Services\PinjamRuangModels;

class DashUser extends Component
{
    use EncryptionTrait;

    public $dataEvents = [];

    public function mount () {
        $this->dataEvents    = $this->loadDataEvent();
    }

    public function loadDataEvent()
    {
        // All Data Tampil
        // $data = PinjamRuangModels::with('toMasterRuang', 'toPinjamRuangDetail', 'toInstansi')
        //     ->whereIn('status', ['Diajukan', 'Disetujui'])
        //     ->get();

        // Tampil Data Tahun Berjalan sampai tahun berikutnya
        // $idInstansi = PegawaiModels::where('id', Auth::user()->id)->first();
        // $startOfThisYear = Carbon::now()->startOfYear();
        // $data = PinjamRuangModels::with(['toMasterRuang', 'toPinjamRuangDetail', 'toInstansi','toPegawai', 'toValidator', 'toInstansiPemohon'])
        //     ->whereIn('status', ['Diajukan', 'Disetujui'])
        //     ->whereDate('tanggal_mulai', '>=', $startOfThisYear)
        //     ->where('id_instansi_ruang', $idInstansi->fk_id_instansi)
        //     ->orderBy('tanggal_mulai', 'ASC')
        //     ->get();

        // Tampil Data Tahun Berjalan sampai tahun berikutnya
        $idInstansi = PegawaiModels::where('id', Auth::user()->id)->first();
        $data       = PinjamRuangModels::with([
                        'toMasterRuang',
                        'toPinjamRuangDetail',
                        'toInstansi',
                        'toPegawai',
                        'toValidator',
                        'toInstansiPemohon'
                    ])
                    ->whereIn('status', ['Diajukan', 'Disetujui'])
                    ->whereYear('tanggal_mulai', '>=', Carbon::now()->year)
                    ->where('id_instansi_ruang', $idInstansi->fk_id_instansi)
                    ->orderBy('tanggal_mulai', 'ASC')
                    ->get();

        $colorMap = [
                'Diajukan'   => '#0d6efd',
                'Disetujui'  => '#198754',
                'Ditolak'    => '#dc3545',
                'Dibatalkan' => '#ffc107',
        ];

        $olah = $data->transform(function($item) use ($colorMap) {
            $color = $colorMap[$item->status] ?? '#6c757d';
            $start = Carbon::parse($item->tanggal_mulai);
            $end   = Carbon::parse($item->tanggal_selesai)->addDay();
            if ($start->lt(today()) && $end->gt(today())) {
                $start = today();
            }

            return [
                'title'     => $item->toMasterRuang->nama_ruang . ' : ' . Carbon::parse($item->waktu_mulai)->format('H:i') . ' - ' . Carbon::parse($item->waktu_selesai)->format('H:i') . ' => '. $item->acara . ' => ' . $item->toInstansi->instansi,
                'start'     => $start->toDateString(),
                'end'       => $end->toDateString(),
                'allDay'    => true,
                'color'     => $color,
                'className' => 'event-bold', //CSS Style
                'extendedProps' => [
                    'ruang'             => $item->toMasterRuang->nama_ruang,
                    'acara'             => $item->acara,
                    'tanggal_mulai'     => $item->tanggal_mulai,
                    'tanggal_selesai'   => $item->tanggal_selesai,
                    'waktu_mulai'       => $item->waktu_mulai,
                    'waktu_selesai'     => $item->waktu_selesai,
                    'jumlah'            => $item->jml_peserta,
                    'status'            => $item->status,
                    'instansi_pengguna' => $item->toInstansiPemohon->instansi,
                    'lokasi_ruang'      => $item->toMasterRuang->alamat,
                    'pemohon'           => ($item->toPegawai->gelar_depan ? $item->toPegawai->gelar_depan . ' ' : '') .
                                           $this->decryptData($item->toPegawai->nama) .
                                           ($item->toPegawai->gelar_belakang ? ', ' . $item->toPegawai->gelar_belakang : ''),
                    'validator'         => ($item->toValidator?->gelar_depan ? $item->toValidator->gelar_depan . ' ' : '') .
                                           ($item->toValidator?->nama ? $this->decryptData($item->toValidator->nama) : '') .
                                           ($item->toValidator?->gelar_belakang ? ', ' . $item->toValidator->gelar_belakang : '')

                ],
            ];
        })->toArray();

        return $olah;
    }

    public function HideModalInfo()
    {
        $this->dispatch( 'CLoseModalInfo' );
    }

    public function render()
    {
        if(Auth::user()->roles == 3) {
            $getId              = Auth::user()->id;
            $idPengelola        = User::with(['toPegawaiModels'])->where('id', $getId)->first();
            $jmlNotif           = PinjamRuangModels::where('user_input', $idPengelola->id)->where('notif_pengguna', 1)->count();
            $dataPinjamRuang    = PinjamRuangModels::with(['toInstansi'])->where('user_input', Auth::user()->id)->where('notif_pengguna', 1)->orderBy('waktu_mulai', 'ASC')->get();

            $tglSekarang        = Carbon::now()->format('Y-m-d');
            $dataDitolak        = PinjamRuangModels::with(['toInstansi'])
                                    ->where('user_input', Auth::user()->id)
                                    ->where('status', 'Ditolak')
                                    ->where('tanggal_mulai', '>=', $tglSekarang)
                                    ->get();

            return view('livewire.services.dashboard.dash-user',[
                'jmlNotif'          => $jmlNotif,
                'dataPinjamRuang'   => $dataPinjamRuang,
                'dataPegawai'       => $idPengelola,
                'dataTolak'         => $dataDitolak
            ])->layout('layouts.services.app');
        }
    }
}
