<?php

namespace App\Livewire\Sensor\Statistics;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use App\Models\SensorLog;
use Livewire\Component;

class Fews extends Component
{
  public $sensor;

  public function mount($sensorId)
  {
    $this->sensor = Sensor::find($sensorId);
  }

  public function getSensorLatestLog()
  {
    return SensorLog::select('water_level')
      ->where('sensor_id', $this->sensor->id)
      ->whereHas('sensor', function ($query) {
        $query->where('type', SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM);
      })->latest()->first();
  }

  public function refresh()
  {
    $this->getSensorLatestLog();
  }

  public function render()
  {
    $sensorLog = $this->getSensorLatestLog();

    return view('livewire.sensor.statistics.fews', compact(
      'sensorLog'
    ));
  }
}
