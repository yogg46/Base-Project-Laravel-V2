<?php

namespace App\Livewire\Part\Services;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.services.app')]
class Footer extends Component
{
    public function render()
    {
        return view('livewire.part.services.footer');
    }
}
