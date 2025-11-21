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
use Livewire\Attributes\Layout;

#[Layout('layouts.services.app')]
class DashAdmin extends Component
{
    use EncryptionTrait;

    public $dataEvents = [];

    public function mount () {
        $this->dispatch('refreshCalendar');
        $this->dataEvents    = $this->loadDataEvent();
    }

    public function loadDataEvent()
    {
         

      
    }

    public function HideModalInfo()
    {
        $this->dispatch( 'CLoseModalInfo' );
    }

    public function render()
    {
        if (Auth::user()->roles == 2) {
            $getId              = Auth::user()->id;
            $idPengelola        = User::with(['toPegawaiModels'])->where('id', $getId)->first();
      
            return view('livewire.services.dashboard.dash-admin',[
                'jmlDiajukan'    => null,
                'jmlDisetujui'   => null,
                'jmlDitolak'     => null,
                'jmlDibatalkan'  => null,
                'dataDiajukan'   => null,
                'dataDisetujui'  => null,
                'dataDitolak'    => null,
                'dataDibatalkan' => null
            ]);

        }
    }
}
