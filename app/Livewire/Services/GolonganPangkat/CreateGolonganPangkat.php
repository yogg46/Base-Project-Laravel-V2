<?php

namespace App\Livewire\Services\GolonganPangkat;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;

use App\Models\Services\GolonganPangkatModels;

class CreateGolonganPangkat extends Component
{
    public $golongan, $pangkat;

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
            GolonganPangkatModels::create([
                'golongan'      => $this->golongan,
                'pangkat'       => $this->pangkat,
                'user_input'    => Auth::user()->id
            ]);
            $this->resetForm();
            return redirect()->route('golongan-pangkat')->with('msgSuksesSimpan', 'Proses Berhasil');
        } catch (\Throwable $th) {
            $this->error();
        }
    }

    public function error() {
        $this->dispatch('msgError');
    }

    public function resetForm()
    {
        $this->reset('golongan');
        $this->reset('pangkat');
    }

    public function backPage()
    {
        return redirect()->route('golongan-pangkat');
    }

    public function render()
    {
        return view('livewire.services.golongan-pangkat.create-golongan-pangkat')->layout('layouts.services.app');
    }
}
