<?php

namespace App\Livewire\Services\GolonganPangkat;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;

use App\Models\Services\GolonganPangkatModels;

class UpdateGolonganPangkat extends Component
{
    public $golongan, $pangkat, $getID;

    public function mount($id)
    {
        $this->getID = $id;

        $data = GolonganPangkatModels::whereRaw('id = :id', ['id' => $id])->first();
        $this->golongan = $data->golongan;
        $this->pangkat  = $data->pangkat;
    }

    public function SaveGolongan()
    {
        $this->validate([
            'golongan'      => 'required',
            'pangkat'       => 'required'
        ],
        [
            'golongan.required'     => 'Golongan Belum Diisi',
            'pangkat.required'      => 'Pangkat Belum Diisi'
        ]);

        try{
            GolonganPangkatModels::where('id', $this->getID)->update([
                'golongan'      => $this->golongan,
                'pangkat'       => $this->pangkat,
                'user_input'    => Auth::user()->id
            ]);
            $this->successSave();
        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function backPage()
    {
        return redirect()->route('golongan-pangkat');
    }

    public function successSave()
    {
        $this->dispatch('msgSuksesSimpan');
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function render()
    {
        return view('livewire.services.golongan-pangkat.update-golongan-pangkat')->layout('layouts.services.app');
    }
}
