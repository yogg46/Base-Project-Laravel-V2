<?php

namespace App\Livewire\Services\GolonganPangkat;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;

use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use App\Models\Services\PegawaiModels;
use App\Models\Services\GolonganPangkatModels;

class GolonganPangkat extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'golongan';

    #[Url(history:true)]
    public $sortDir = 'ASC';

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

        $this->sortBy   = $sortByField;
        $this->sortDir  = 'ASC';
    }

    public function ConfirmDelete($id) {
        $Data = GolonganPangkatModels::where('id', $id)->first();
        $this->dispatch('msgHapus', ['id' => $Data->id, 'golongan' => $Data->golongan]);
    }

    public function HapusData($id) {
        try {
            $cekData = PegawaiModels::where('fk_id_pangkat', $id)->first();
            if(!empty($cekData)) {
                $this->dispatch('msgTerpakai');
            }else{
                GolonganPangkatModels::where('id', $id)->update([
                    'user_input' => Auth::user()->id
                ]);
                GolonganPangkatModels::where('id', $id)->delete();
            }
            $this->successDelete();

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function successDelete() {
        $this->dispatch('msgSuksesHapus');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function createPage()
    {
        return redirect()->route('create-golongan-pangkat');
    }

    public function render()
    {
        $find      = '%' . $this->search . '%';
        $data = GolonganPangkatModels::search($find)->orderBy($this->sortBy, $this->sortDir)->paginate($this->PerPage);

        return view('livewire.services.golongan-pangkat.golongan-pangkat',
        [
            'gols'    => $data
        ])->layout('layouts.services.app');
    }
}
