<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use App\Services\SensorSettingService;
use Livewire\Component;

class Settings extends Component
{
  protected SensorSettingService $sensorSettingService;

  public Sensor $sensor;
  public $sensorSettingId, $sensorSetting;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh'
    ];
  }

  protected function getDisplayedSensorSettings()
  {
    $this->sensorSettingId = $this->sensor->sensorSetting()->select('id')->pluck('id')->first();
    $this->sensorSetting = $this->sensorSettingService->getSensorSettingsData($this->sensor);
  }

  public function boot(SensorSettingService $sensorSettingService)
  {
    $this->sensorSettingService = $sensorSettingService;
  }

  public function mount($sensorId)
  {
    $this->sensor = Sensor::find($sensorId);
    $this->getDisplayedSensorSettings();
  }

  public function render()
  {
    return view('livewire.sensor.settings');
  }
}
