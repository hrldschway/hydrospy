<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use Livewire\Component;

class Settings extends Component
{
    public $sensor;
    public $sensorSetting;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
        $this->sensorSetting = $this->sensor->sensorSetting;
    }

    public function render()
    {
        return view('livewire.sensor.settings');
    }
}
