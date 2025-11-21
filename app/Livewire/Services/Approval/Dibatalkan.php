<?php

namespace App\Livewire\Services\Approval;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

use App\Helpers\EncryptionTrait;

use App\Models\User;
use App\Models\Services\RoleModels;
use App\Models\Services\InstansiModels;
use App\Models\Services\GolonganPangkatModels;
use App\Models\Services\PegawaiModels;
use App\Models\Services\PinjamRuangModels;
use App\Models\Services\PinjamRuangDetailModels;
use App\Models\Services\MasterRuangModels;

class Dibatalkan extends Component
{
    use WithPagination, WithoutUrlPagination, EncryptionTrait;

    public $lowerSearch;

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'tanggal_mulai';

    #[Url(history:true)]
    public $sortDir = 'DESC';

    #[Url(history:true)]
    public $search = '';

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function setSortBy($sortByField)
    {
        if($this->sortBy === $sortByField){
            $this->sortDir = ($this->sortDir == "ASC") ? 'DESC' : "ASC";
            return;
        }

        $this->sortBy = $sortByField;
        $this->sortDir = 'DESC';
    }

    public function updatedSearch()
    {
        $this->lowerSearch = strtolower($this->search);
    }

    public function render()
    {
        $getId              = Auth::user()->id;
        $idPengelola        = User::with(['toPegawaiModels'])->where('id', $getId)->first();

        if(Auth::user()->roles == 2 || Auth::user()->roles == 7) {
            $find = '%' . $this->lowerSearch . '%';
            $getData = PinjamRuangModels::with(['toMasterRuang','toInstansiPemohon', 'toPegawai'])
            ->where('id_instansi_ruang', $idPengelola->toPegawaiModels->fk_id_instansi)
            ->where('acara', 'like', "%{$find}%")
            ->where('status', 'Dibatalkan')
            ->orderBy($this->sortBy, $this->sortDir)
            ->orderBy('waktu_mulai', 'DESC')
            ->paginate($this->PerPage);

            return view('livewire.services.approval.dibatalkan',[
                'data'  => $getData
            ])->layout('layouts.services.app');
        }elseif(Auth::user()->roles == 3) {
            $find = '%' . $this->lowerSearch . '%';
            $getData = PinjamRuangModels::with(['toMasterRuang','toInstansiPemohon', 'toPegawai'])
            ->where('user_input', $getId)
            ->where('acara', 'like', "%{$find}%")
            ->where('status', 'Dibatalkan')
            ->orderBy($this->sortBy, $this->sortDir)
            ->orderBy('waktu_mulai', 'DESC')
            ->paginate($this->PerPage);

            return view('livewire.services.approval.dibatalkan',[
                'data'  => $getData
            ])->layout('layouts.services.app');
        }
    }
}
