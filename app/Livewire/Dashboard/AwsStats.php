<?php

namespace App\Livewire\Dashboard;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use App\Models\SensorLog;
use Livewire\Component;

class AwsStats extends Component
{
    public function getAwsStats()
    {
        $isPinnedSensorId = Sensor::where('is_pinned', true)
            ->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION)
            ->first()->id;

        return SensorLog::whereHas('sensor', function ($query) use ($isPinnedSensorId) {
            $query->when($isPinnedSensorId, function ($query) use ($isPinnedSensorId) {
                $query->where('id', $isPinnedSensorId);
            })->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })->orderByDesc('created_at');
    }

    public function refresh()
    {
        $this->getAwsStats();
    }

    public function render()
    {
        $latestAwsData = $this->getAwsStats()->first();

        return view('livewire.dashboard.aws-stats', compact('latestAwsData'));
    }
}
