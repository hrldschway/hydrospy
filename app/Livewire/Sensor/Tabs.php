<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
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
    }

    public function changeTabDisplay($value)
    {
        $this->tabDisplay = $value;
    }

    public function render()
    {
        return view('livewire.sensor.tabs');
    }
}
