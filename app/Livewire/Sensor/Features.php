<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use LivewireUI\Modal\ModalComponent;

class Features extends ModalComponent
{
    public $sensor;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function render()
    {
        return view('livewire.sensor.features');
    }
}
