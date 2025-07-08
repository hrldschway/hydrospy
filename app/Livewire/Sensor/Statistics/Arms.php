<?php

namespace App\Livewire\Sensor\Statistics;

use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\WeatherConfiguration;
use Livewire\Component;

class Arms extends Component
{
    public $sensor;
    public $precipitationLevel;
    public $rainLevel;
    public $color;
    public $solarRadiation;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
        $this->initializePrecipitationLevel();
        $this->getSensorLog();
    }

    public function initializePrecipitationLevel()
    {
        $this->precipitationLevel = 15;

        switch ($this->precipitationLevel) {
            case ($this->precipitationLevel >= 1 && $this->precipitationLevel <= 5):
                $this->rainLevel = 1;
                $this->color = 'success';
                break;
            case ($this->precipitationLevel >= 6 && $this->precipitationLevel <= 10):
                $this->rainLevel = 2;
                $this->color = 'success';
                break;
            case ($this->precipitationLevel >= 11 && $this->precipitationLevel <= 15):
                $this->rainLevel = 3;
                $this->color = 'warning';
                break;
            case ($this->precipitationLevel >= 16 && $this->precipitationLevel <= 20):
                $this->rainLevel = 4;
                $this->color = 'warning';
                break;
            case ($this->precipitationLevel >= 21 && $this->precipitationLevel <= 25):
                $this->rainLevel = 5;
                $this->color = 'danger';
                break;
            case ($this->precipitationLevel > 25):
                $this->rainLevel = 6;
                $this->color = 'danger';
                break;
            default:
                $this->color = 'muted';
                break;
        }
    }

    public function getSensorLog()
    {
        return SensorLog::where('sensor_id', $this->sensor->id)
            ->orderByDesc('created_at');
    }

    public function refresh()
    {
        $this->getSensorLog();
    }

    public function render()
    {
        $sensorLog = $this->getSensorLog()->first();
        $weatherConfigurations = WeatherConfiguration::where('sensor_id', $this->sensor->id)
            ->where('is_displayed', true)
            ->orderBy('order')
            ->get();

            // dd($weatherConfigurations);

        return view('livewire.sensor.statistics.aws', 
            compact(
                'sensorLog',
                'weatherConfigurations'
            )
        );
    }
}
