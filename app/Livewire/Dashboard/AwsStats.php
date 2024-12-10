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
        $isPinnedSensor = Sensor::where('is_pinned', true)
            ->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION)
            ->first();

        return SensorLog::whereHas('sensor', function ($query) use ($isPinnedSensor) {
            $query->when($isPinnedSensor, function ($query) use ($isPinnedSensor) {
                $query->where('id', $isPinnedSensor->id);
            })->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })->orderByDesc('created_at');
    }

    public function refresh()
    {
        $this->getAwsStats();
    }

    public function render()
    {
        $latestAwsData = $this->getAwsStats()->with('sensor')->first();

        return view('livewire.dashboard.aws-stats', compact('latestAwsData'));
    }
}
