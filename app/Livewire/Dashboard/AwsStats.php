<?php

namespace App\Livewire\Dashboard;

use App\Enums\SensorTypeEnum;
use App\Models\SensorLog;
use Livewire\Component;

class AwsStats extends Component
{
    public function getAwsStats()
    {
        return SensorLog::select('temperature', 'humidity', 'barometric_pressure', 'wind_speed_kph', 'created_at')->whereHas('sensor', function ($query) {
            $query->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION);
        })->orderBy('created_at');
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
