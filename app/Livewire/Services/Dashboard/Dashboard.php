<?php

namespace App\Livewire\Services\Dashboard;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.services.dashboard.dashboard')->layout('layouts.services.app');
    }
}
