<?php

namespace App\Livewire\Agency;

use App\Models\Agency;
use Livewire\Component;

class AgencyDetails extends Component
{
    public $agency;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($agencyId)
    {
        $this->agency = Agency::find($agencyId);
    }

    public function render()
    {
        return view('livewire.agency.agency-details');
    }
}
