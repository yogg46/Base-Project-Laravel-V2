<?php

namespace App\Livewire\Part\Services;

use Livewire\Component;
use Livewire\Attributes\Layout;
#[Layout('layouts.services.app')]
class LeftMenu extends Component
{
    public function render()
    {
        return view('livewire.part.services.left-menu');
    }
}
