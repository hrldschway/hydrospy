<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use App\Models\SensorSetting;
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
    $this->sensorSetting = SensorSetting::firstOrNew([
      'sensor_id' => $sensorId
    ]);
  }

  public function render()
  {
    return view('livewire.sensor.settings');
  }
}
