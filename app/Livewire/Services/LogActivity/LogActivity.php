<?php

namespace App\Livewire\Services\LogActivity;

use Livewire\Component;

use Livewire\Attributes\Url;
use Livewire\WithPagination;

use Livewire\Attributes\Layout;
use Livewire\WithoutUrlPagination;
use App\Models\Services\LogActivityModels;

#[Layout('layouts.services.app')]
class LogActivity extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $th1, $th2;
    public $lowerSearch = '';

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'updated_at';

    #[Url(history:true)]
    public $sortDir = 'DESC';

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

        $this->sortBy = $sortByField;
        $this->sortDir = 'DESC';
    }

    public function updatedSearch()
    {
        $this->lowerSearch = strtolower($this->search);
    }

    public function render()
    {
        $find       = '%' . $this->search . '%';
        $Logs       =  LogActivityModels::search($find)->orderBy($this->sortBy, $this->sortDir)->paginate($this->PerPage);

        return view('livewire.services.log-activity.log-activity', compact('Logs'));
    }
}
