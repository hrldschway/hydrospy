<?php

namespace App\Livewire\SensorGroup;

use App\Enums\SensorTypeEnum;
use App\Models\DummySensorLog;
use App\Models\SensorGroup;
use App\Models\SensorLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class SensorGroupDashboard extends Component
{
  use LivewireAlert;

  public $sensorGroup;
  public $solarRadiation;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh'
    ];
  }

  public function mount($sensorGroupId)
  {
    $this->sensorGroup = SensorGroup::find($sensorGroupId);
  }

  public function getSensorLogs($sensorId)
  {
    return SensorLog::where('sensor_id', $sensorId);
  }

  public function refresh()
  {
    $this->getSensorLatestLog();
    $this->getSolarRadiationData();
    $this->getDummySensorLog();
  }

  public function getSolarRadiationData()
  {
    $value = 0;
    $time = date('H:i');
    switch ($time) {
      case $time >= '17:00':
        $value = 0;
        break;
      case $time >= '00:00' && $time <= '06:59':
        $value = 0;
        break;
      case $time >= '07:00' && $time <= '07:59':
        $value = 170;
        break;
      case $time >= '08:00' && $time <= '08:59':
        $value = 174;
        break;
      case $time >= '09:00' && $time <= '09:59':
        $value = 211;
        break;
      case $time >= '10:00' && $time <= '10:59':
        $value = 186;
        break;
      case $time >= '11:00' && $time <= '11:59':
        $value = 190;
        break;
      case $time >= '12:00' && $time <= '12:59':
        $value = 293;
        break;
      case $time >= '13:00' && $time <= '13:59':
        $value = 244;
        break;
      case $time >= '14:00' && $time <= '14:59':
        $value = 170;
        break;
      case $time >= '15:00' && $time <= '15:59':
        $value = 68;
        break;
      case $time >= '16:00' && $time <= '16:59':
        $value = 4;
        break;
    }

    $this->solarRadiation = $value;
  }

  public function getSensorLatestLog()
  {
    $user = Auth::user();
    $query = SensorLog::select(
      'sensors.id as sensor_id',
      'sensors.code',
      'sensors.type',
      'sensor_logs.water_level',
      'sensor_logs.wind_direction_degrees',
      'sensor_logs.wind_direction_label',
      'sensor_logs.wind_speed_kph',
      'sensor_logs.wind_speed_label',
      'sensor_logs.gust_kph',
      'sensor_logs.rainfall_mm',
      'sensor_logs.rainfall_label',
      'sensor_logs.precipitation_percentage',
      'sensor_logs.precipitation_rate_mm_per_hour',
      'sensor_logs.soil_moisture',
      'sensor_logs.temperature',
      'sensor_logs.humidity',
      'sensor_logs.barometric_pressure',
      'sensor_logs.sea_level_pressure',
      'sensor_logs.vapor_pressure',
      'sensor_logs.lightning_distance_km',
      'sensor_logs.lightning_event_count',
      'sensor_logs.solar_radiation',
      'sensor_logs.heat_index',
      'sensor_logs.log_at',
      'sensor_logs.created_at'
    )
      ->join('sensors', 'sensors.id', 'sensor_logs.sensor_id')
      ->where('sensors.sensor_group_id', $this->sensorGroup->id)
      ->where('sensors.type', SensorTypeEnum::AUTOMATED_WEATHER_STATION)
      ->where(function ($query) {
        $query->whereIn(
          'sensor_logs.id',
          DB::table('sensor_logs')
            ->selectRaw('MAX(id) AS latest_id, sensor_id')
            ->groupBy('sensor_id')
            ->pluck('latest_id')
        );
      })
      ->orderByDesc('sensor_logs.created_at');

    if ($user->barangay_id != null) {
      $query->where('barangay_id', $user->barangay_id)
        ->where('city_id', $user->city_id)
        ->where('province_id', $user->province_id);
    }

    public function getSensorLatestLog()
    {
        $user = Auth::user();
        $query = SensorLog::select(
                'sensors.id as sensor_id', 
                'sensors.code', 
                'sensors.type',
                'sensor_logs.water_level',
                'sensor_logs.wind_direction_degrees',
                'sensor_logs.wind_direction_label',
                'sensor_logs.wind_speed_kph',
                'sensor_logs.wind_speed_label',
                'sensor_logs.gust_kph',
                'sensor_logs.rainfall_mm',
                'sensor_logs.rainfall_label',
                'sensor_logs.precipitation_percentage',
                'sensor_logs.precipitation_rate_mm_per_hour',
                'sensor_logs.soil_moisture',
                'sensor_logs.temperature',
                'sensor_logs.humidity',
                'sensor_logs.barometric_pressure',
                'sensor_logs.sea_level_pressure',
                'sensor_logs.vapor_pressure',
                'sensor_logs.lightning_distance_km',
                'sensor_logs.lightning_event_count',
                'sensor_logs.solar_radiation',
                'sensor_logs.uv_radiation',
                'sensor_logs.heat_index',
                'sensor_logs.log_at',
                'sensor_logs.created_at'
            )
            ->join('sensors', 'sensors.id', 'sensor_logs.sensor_id')
            ->where('sensors.sensor_group_id', $this->sensorGroup->id)
            ->where('sensors.type', SensorTypeEnum::AUTOMATED_WEATHER_STATION)
            ->where(function ($query) {
                $query->whereIn(
                'sensor_logs.id',
                DB::table('sensor_logs')
                    ->selectRaw('MAX(id) AS latest_id, sensor_id')
                    ->groupBy('sensor_id')
                    ->pluck('latest_id')
                );
            })
            ->orderByDesc('sensor_logs.created_at');

        if ($user->barangay_id != null) {
            $query->where('barangay_id', $user->barangay_id)
                ->where('city_id', $user->city_id)
                ->where('province_id', $user->province_id);
        }

        if ($user->city_id != null && $user->barangay_id == null) {
            $query->where('city_id', $user->city_id)
                ->where('province_id', $user->province_id);
        }

        if ($user->province_id != null && $user->city_id == null && $user->barangay_id == null) {
            $query->where('province_id', $user->province_id);
        }

        return $query;
    }

    if ($user->province_id != null && $user->city_id == null && $user->barangay_id == null) {
      $query->where('province_id', $user->province_id);
    }

    return $query;
  }

  public function getDummySensorLog()
  {
    $getSensorIdWithNullData = $this->getSensorLatestLog()
      ->whereNull('temperature')
      ->whereNull('humidity')
      ->whereNull('heat_index')
      ->whereNull('barometric_pressure')
      ->whereNull('sea_level_pressure')
      ->whereNull('vapor_pressure')
      ->first();

    return DummySensorLog::when($getSensorIdWithNullData, function ($query) use ($getSensorIdWithNullData) {
      $query->where('sensor_id', $getSensorIdWithNullData->sensor_id);
    })->orderByDesc('created_at');
  }

  public function render()
  {
    $sensorsWithLatestLog = $this->getSensorLatestLog()->get();
    $dummySensorLog = $this->getDummySensorLog()->first();

    dump($sensorsWithLatestLog);

    return view('livewire.sensor-group.sensor-group-dashboard',  compact(
      'sensorsWithLatestLog',
      'dummySensorLog'
    ));
  }
}
