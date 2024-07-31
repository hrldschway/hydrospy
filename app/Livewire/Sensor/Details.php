<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use Livewire\Component;

class Details extends Component
{
    public $sensor;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }
    
    public function render()
    {
        return view('livewire.sensor.details');
    }
}
