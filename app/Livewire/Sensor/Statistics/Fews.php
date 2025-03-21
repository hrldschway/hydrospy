<?php

namespace App\Livewire\Sensor\Statistics;

use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\WaterData;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Fews extends Component
{
  public $sensor;
  public $waterLevels = [
    'Level One',
    'Level Two',
    'Level Three',
    'Level Four',
    'Level Five',
    'Level Six',
  ];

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
    $sensorThresholds = $this->sensor->thresholds()
      ->select('label', DB::raw("CONCAT(threshold_value, ' ', unit) AS value"))
      ->whereIn('label', $this->waterLevels)
      ->get()
      ->keyBy('label');

    return view('livewire.sensor.statistics.fews', compact('sensorLog', 'sensorThresholds'));
  }
}
