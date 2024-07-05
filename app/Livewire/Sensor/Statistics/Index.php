<?php

namespace App\Livewire\Sensor\Statistics;

use App\Models\Sensor;
use Livewire\Component;

class Index extends Component
{
    public $sensor;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function render()
    {
        return view('livewire.sensor.statistics.index');
    }
}
