<?php

namespace App\Livewire\NotFound;

use Livewire\Attributes\Layout;
use Livewire\Component;


#[Layout('layouts.not-found.not-found')]
class NotFound extends Component
{
    public function render()
    {
        return view('livewire.not-found.not-found');
    }
}
