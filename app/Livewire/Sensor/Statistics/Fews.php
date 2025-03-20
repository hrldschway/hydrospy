<?php

namespace App\Livewire\Sensor\Statistics;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\WaterData;
use Livewire\Component;

class Fews extends Component
{
  public $sensor;

  public function mount($sensorId)
  {
    $this->sensor = Sensor::find($sensorId);
  }

  protected function getSensorLogWaterData()
  {
    return WaterData::select('level_one', 'level_two', 'level_three', 'level_four', 'level_five', 'level_six')
      ->where(
        'sensor_log_id',
        $sensorLogId = SensorLog::select('id')
          ->where('sensor_id', $this->sensor->id)->latest()->pluck('id')->first()
      )
      ->first();
  }

  public function refresh()
  {
    $this->getSensorLogWaterData();
  }

  public function render()
  {
    $sensorLog = $this->getSensorLogWaterData();

    return view('livewire.sensor.statistics.fews', compact(
      'sensorLog'
    ));
  }
}
