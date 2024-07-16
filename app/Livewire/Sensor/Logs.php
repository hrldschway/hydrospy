<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use Livewire\Component;

class Logs extends Component
{
    public $sensor;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function render()
    {
        $sensorLogs = $this->sensor->sensorLogs()
            ->orderByDesc('id')->paginate();

        return view('livewire.sensor.logs', 
            compact('sensorLogs'));
    }
}
