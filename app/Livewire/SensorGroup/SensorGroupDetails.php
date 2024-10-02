<?php

namespace App\Livewire\SensorGroup;

use App\Models\SensorGroup;
use Livewire\Component;

class SensorGroupDetails extends Component
{
    public $sensorGroup;

    public function mount($sensorGroupId)
    {
        $this->sensorGroup = SensorGroup::find($sensorGroupId);
    }

    public function render()
    {
        return view('livewire.sensor-group.sensor-group-details');
    }
}
