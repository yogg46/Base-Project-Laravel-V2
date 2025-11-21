<?php

namespace App\Livewire\Interface\Home;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Helpers\EncryptionTrait;

use App\Models\User;
use App\Models\Services\PegawaiModels;
use App\Models\Services\PinjamRuangModels;
use App\Models\Services\InstansiModels;
use App\Models\Services\MasterRuangModels;
use Livewire\Attributes\Layout;

#[Layout('layouts.interface.app')]
class Home extends Component
{

    use EncryptionTrait;

    public $dataEvents = [];
    // public $idInstansi, $lowerSearch, $search = '';

    public function mount()
    {
        // $this->idInstansi = $id;
        $this->dataEvents    = $this->loadDataEvent();
    }

    public function loadDataEvent()
    {
        // All Data Tampil
        // $data = PinjamRuangModels::with('toMasterRuang', 'toPinjamRuangDetail', 'toInstansi')
        //     ->whereIn('status', ['Diajukan', 'Disetujui'])
        //     ->get();

        // Tampil Data Tahun Berjalan sampai tahun berikutnya
        $startOfThisYear = Carbon::now()->startOfYear();
        $data =  [];

        $colorMap = [
            'Diajukan'   => '#0d6efd',
            'Disetujui'  => '#198754',
            'Ditolak'    => '#dc3545',
            'Dibatalkan' => '#ffc107',
        ];

        $olah =   $data;
        return $olah;
    }

    public function HideModalInfo()
    {
        $this->dispatch('CLoseModalInfo');
    }

    public function render()
    {
        $currentMonthName = Carbon::now()->translatedFormat('F Y');
        $tglSekarang      = Carbon::now()->toDateString();
        // $startOfThisMonth = Carbon::now()->startOfMonth();
        // $endOfThisMonth   = Carbon::now()->endOfMonth();

        $dataBlnBerjalan  = [];

        // $insatansi        = InstansiModels::where('id',  $this->idInstansi)->first();
        $ruang            = [];
        return view('livewire.interface.home.home', ([
            'dataBulan'   => $dataBlnBerjalan,
            'bulan'       => $currentMonthName,
            // 'instansi'    => $insatansi,
            'ruang'       => $ruang
        ]));
    }
}
