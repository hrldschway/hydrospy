<?php

namespace App\Livewire\Evacuation;

use App\Models\Evacuation;
use Livewire\Component;

class EvacuationDetails extends Component
{
    public $evacuation;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($evacuationId)
    {
        $this->evacuation = Evacuation::find($evacuationId);
    }

    public function render()
    {
        return view('livewire.evacuation.evacuation-details');
    }
}
