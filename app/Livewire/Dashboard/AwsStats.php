<?php

namespace App\Livewire\Dashboard;

use App\Enums\SensorTypeEnum;
use App\Models\DummySensorLog;
use App\Models\SensorLog;
use Livewire\Component;

class AwsStats extends Component
{
    public function getAwsStats()
    {
        $isPinnedSensorId = auth()->user()->pinned_sensor_id;

        return SensorLog::whereHas('sensor', function ($query) use ($isPinnedSensorId) {
            $query->when($isPinnedSensorId, function ($query) use ($isPinnedSensorId) {
                $query->where('id', $isPinnedSensorId);
            })->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })->orderByDesc('created_at');
    }

    public function getDummyAwsStats()
    {
        $isPinnedSensorId = auth()->user()->pinned_sensor_id;

        return DummySensorLog::whereHas('sensor', function ($query) use ($isPinnedSensorId) {
            $query->when($isPinnedSensorId, function ($query) use ($isPinnedSensorId) {
                $query->where('id', $isPinnedSensorId);
            })->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })->orderByDesc('created_at');
    }

    public function refresh()
    {
        $this->getAwsStats();
        $this->getDummyAwsStats();
    }

    public function render()
    {
        $latestAwsData = $this->getAwsStats()->with('sensor')->first();
        $latestDummyAwsData = $this->getDummyAwsStats()->with('sensor')->first();

        return view('livewire.dashboard.aws-stats', 
            compact(
                'latestAwsData',
                'latestDummyAwsData'
            )
        );
    }
}
