<?php

namespace App\Livewire\SensorGroup;

use App\Enums\SensorTypeEnum;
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
                'sensor_logs.soil_moisture',
                'sensor_logs.temperature',
                'sensor_logs.humidity',
                'sensor_logs.barometric_pressure',
                'sensor_logs.sea_level_pressure',
                'sensor_logs.vapor_pressure',
                'sensor_logs.altitude',
                'sensor_logs.lightning_distance_km',
                'sensor_logs.lightning_event_count',
                'sensor_logs.solar_radiation',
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

    public function render()
    {
        $sensorsWithLatestLog = $this->getSensorLatestLog()->get();

        return view('livewire.sensor-group.sensor-group-dashboard', 
            compact(
                'sensorsWithLatestLog'
            )
        );
    }
}
