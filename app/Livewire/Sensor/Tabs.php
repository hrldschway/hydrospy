<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use App\Models\SensorLog;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Tabs extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'tabDisplay' => ['except' => 'hydrospy']
    ];

    public $sensor;
    public $tabDisplay = 'statistics';

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
        $this->getSensorLog();
    }

    public function changeTabDisplay($value)
    {
        $this->tabDisplay = $value;
    }

    public function refresh()
    {
        $this->getSensorLog();
    }

    public function getSensorLog()
    {
        return SensorLog::where('sensor_id', $this->sensor->id)
            ->orderByDesc('created_at');
    }

    public function render()
    {
        $sensorLog = $this->getSensorLog()->first();

        return view('livewire.sensor.tabs', 
            compact('sensorLog'));
    }
}
