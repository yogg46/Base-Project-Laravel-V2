<?php

namespace App\Livewire\Services\Instansi;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;

use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use App\Models\Services\InstansiModels;
use App\Models\Services\KategoriInstansiModels;
use App\Models\Services\PpidSubSubMenuModels;

class Instansi extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $instansi, $instansiEdit, $kategori, $kategoriEdit, $kelembagaan, $kelembagaanEdit, $link, $linkEdit;
    public $idEdit, $kategoris, $kelembagaans;

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'instansi';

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
        $this->kategoris = KategoriInstansiModels::where('publish', '=', 'Y')->orderBy('urutan')->get();
    }

    public function SaveInstansi()
    {
        $this->validate(
            [
                'kategori' => 'required',
                'instansi' => 'required'
            ],
            [
                'kategori.required' => 'Kategori Perangkat Daerah Belum Diisi',
                'instansi.required' => 'Nama Perangkat Daerah Belum Diisi'
            ]
        );
        try {
            InstansiModels::create( [
                'instansi'          => $this->instansi,
                'link'              => $this->link,
                'fk_id_kategori'    => $this->kategori,
                'user_input'        => Auth::user()->id
            ]
            );
            $this->successSave();
            $this->resetForm();
            $this->dispatch('reset-select2');
        } catch ( \Throwable $th ) {
            $this->error();
        }
    }

    public function ViewEditInstansi($id)
    {
        $this->resetValidation();
        $Data = InstansiModels::where('id', $id)->first();
        $this->idEdit       = $Data->id;
        $this->instansiEdit = $Data->instansi;
        $this->linkEdit     = $Data->link;
        $this->kategoriEdit = $Data->fk_id_kategori;
        $this->kelembagaanEdit = $Data->fk_id_kelembagaan;

        $this->dispatch('ShowModalEditInstansi');
    }

    public function HideModalEditInstansi() {
        $this->resetValidation();
        $this->dispatch( 'CloseModalEditInstansi' );
    }

    public function EditInstansi() {
        $this->validate([
            'kategoriEdit' => 'required',
            'instansiEdit' => 'required'
        ],
        [
            'kategoriEdit.required' => 'Kategori Perangkat Daerah Belum Disisi',
            'instansiEdit.required' => 'Perangkat Daerah Belum Disisi'
        ]);

        try {
            InstansiModels::find($this->idEdit)->update([
                'instansi'          => $this->instansiEdit,
                'link'              => $this->linkEdit,
                'fk_id_kategori'    => $this->kategoriEdit,
                'user_input'        => Auth::user()->id
            ]);
            $this->successSave();

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function ConfirmDelete($id) {
        $Data = InstansiModels::where('id', $id)->first();
        $this->dispatch('msgHapus', ['id' => $Data->id, 'instansi' => $Data->instansi]);
    }

    public function HapusData($id) {
        try {
            InstansiModels::where('id', $id)->update([
                'user_input' => Auth::user()->id
            ]);
            InstansiModels::where('id', $id)->delete();
            $this->successDelete();

        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function successSave() {
        $this->dispatch('msgSuksesSimpan');
    }

    public function successDelete() {
        $this->dispatch('msgSuksesHapus');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function resetForm() {
        $this->reset('instansi');
        $this->reset('link');
        $this->resetvalidation();
    }

    public function render() {
        $find           = '%' . $this->search . '%';
        $DataInstansi   = InstansiModels::select(
            'instansi_afs.id',
            'instansi_afs.instansi',
            'instansi_afs.fk_id_kategori',
            'instansi_afs.link',
            'kategori_instansi_afs.id as idkategori',
            'kategori_instansi_afs.urutan',
            'kategori_instansi_afs.kategori',
            'kategori_instansi_afs.publish')
            ->join('kategori_instansi_afs', 'instansi_afs.fk_id_kategori' , '=', 'kategori_instansi_afs.id')
            ->search($find)
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate($this->PerPage);

        return view( 'livewire.services.instansi.instansi', compact('DataInstansi') )->layout( 'layouts.services.app' );
    }
}
