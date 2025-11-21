<?php

namespace App\Livewire\Services\Dashboard;

use Livewire\Component;

use Illuminate\Support\Facades\Http;

class DashSuperAdmin extends Component
{
    public function render()
    {
        return view('livewire.services.dashboard.dash-super-admin')->layout('layouts.services.app');
    }
}
