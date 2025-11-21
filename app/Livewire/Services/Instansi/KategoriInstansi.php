<?php

namespace App\Livewire\Services\Instansi;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;

use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use App\Models\Services\StatusModels;
use App\Models\Services\KategoriInstansiModels;
use App\Models\Services\InstansiModels;

class KategoriInstansi extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $urutan, $kategori, $publish;
    public $idEdit, $urutanEdit, $kategoriEdit, $publishEdit;
    public $Statuss = [];

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'urutan';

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

    public function mount()
    {
        $this->Statuss     = StatusModels::all();
    }

    public function SaveKategori()
    {
        $this->validate([
            'urutan'    => 'required',
            'kategori'  => 'required',
            'publish'   => 'required'
        ],
        [
            'urutan.required'   => 'Urutan Belum Diisi',
            'kategori.required' => 'Kategori Belum Diisi',
            'publish.required'  => 'Publish Belum Diisi'
        ]);

        try {
            KategoriInstansiModels::create([
                'urutan'        => $this->urutan,
                'kategori'      => $this->kategori,
                'publish'       => $this->publish,
                'user_input'    => Auth::user()->id
            ]);

            $this->reset('urutan');
            $this->reset('kategori');
            $this->dispatch('reset-select2');
            $this->successSave();

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function successSave()
    {
        $this->dispatch('msgSuksesSimpan');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function confirmPublish($id)
    {
        $DataID = KategoriInstansiModels::where('id', $id)->first();

        if($DataID->publish == 'N') {
            $this->dispatch('msgPublish', ['id' => $DataID->id, 'kategori'=> $DataID->kategori]);
        }elseif($DataID->publish == 'Y'){
            $this->dispatch('msgNoPublish', ['id' => $DataID->id, 'kategori'=> $DataID->kategori]);
        }
    }
    public function PublishData($id)
    {
        $DataID = KategoriInstansiModels::where('id', $id)->first();

        if($DataID->publish == 'N') {
            KategoriInstansiModels::where('id', $id)->update([
                'publish'       => 'Y',
                'user_input'    => Auth::user()->id
            ]);
            $this->dispatch('msgSuksesSimpan');
        }elseif($DataID->publish == 'Y'){
            KategoriInstansiModels::where('id', $id)->update([
                'publish'       => 'N',
                'user_input'    => Auth::user()->id
            ]);
            $this->dispatch('msgSuksesSimpan');
        }
    }

    public function EditKategori($id)
    {
        $this->resetValidation();
        $DataKategoris = KategoriInstansiModels::where('id', $id)->first();
        $this->idEdit       = $DataKategoris->id;
        $this->urutanEdit   = $DataKategoris->urutan;
        $this->kategoriEdit = $DataKategoris->kategori;
        $this->publishEdit  = $DataKategoris->publish;

        $this->dispatch('ShowModalEditKategori');
    }

    public function HideModalEditKategori()
    {
        $this->resetValidation();
        $this->reset('urutanEdit');
        $this->reset('kategoriEdit');
        $this->dispatch('reset-select2');
        $this->dispatch( 'CloseModalEditKategori' );
    }

    public function SaveKategoriEdit()
    {
        if($this->publishEdit == null) {
            $this->validate([
                'urutanEdit'    => 'required',
                'kategoriEdit'  => 'required',
                'publishEdit'   => 'required'
            ],
            [
                'urutanEdit.required'   => 'Urutan Belum Diisi',
                'kategoriEdit.required' => 'Kategori Belum Diisi',
                'publishEdit.required'  => 'Publish Belum Diisi'
            ]);
        }else{
            $this->validate([
                'urutanEdit'    => 'required',
                'kategoriEdit'  => 'required'
            ],
            [
                'urutanEdit.required'   => 'Urutan Belum Diisi',
                'kategoriEdit.required' => 'Kategori Belum Diisi'
            ]);
        }
        try {
            KategoriInstansiModels::where('id', $this->idEdit)->update([
                'urutan'        => $this->urutanEdit,
                'kategori'      => $this->kategoriEdit,
                'publish'       => $this->publishEdit,
                'user_input'    => Auth::user()->id
            ]);

            $this->successSave();

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function ConfirmDelete($id)
    {
        $Data = KategoriInstansiModels::where('id', $id)->first();
        $this->dispatch('msgHapus', ['id' => $Data->id, 'kategori' => $Data->kategori]);
    }

    public function HapusData($id) {
        try {
            $CekKategori = InstansiModels::where('fk_id_kategori', $id)->first();
            if(!empty($CekKategori)) {
                $this->dispatch('msgTerpakai');
            }else{
                KategoriInstansiModels::where('id', $id)->update([
                    'user_input' => Auth::user()->id
                ]);
                KategoriInstansiModels::where('id', $id)->delete();
                $this->dispatch('msgSuksesHapus');
            }

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function render()
    {
        $find      = '%' . $this->search . '%';
        $Kategoris = KategoriInstansiModels::search($find)->orderBy($this->sortBy, $this->sortDir)->paginate($this->PerPage);
        return view('livewire.services.instansi.kategori-instansi', compact('Kategoris'))->layout('layouts.services.app');
    }
}
