<?php

namespace App\Livewire\SensorGroup;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use App\Models\SensorGroup;
use App\Models\SensorLog;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class SensorGroupDashboard extends Component
{
    use LivewireAlert;

    public $sensorGroup;
    public $days, $hours, $minutes, $seconds;
    public $floodLevel;
    public $bgColor1, $bgColor2, $bgColor3, 
        $bgColor4, $bgColor5, $bgColor6;
    public $textColor1, $textColor2, $textColor3, 
        $textColor4, $textColor5, $textColor6;

    public function mount($sensorGroupId)
    {
        $this->sensorGroup = SensorGroup::find($sensorGroupId);
        $this->getFloodLevelColor();
    }

    public function getFloodLevelColor()
    {
        $sensorIds = Sensor::select('id')
            ->where('type', SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM)
            ->where('sensor_group_id', $this->sensorGroup->id)
            ->pluck('id');

        $recentlyActiveFloodSensor = SensorLog::whereIn('sensor_id', $sensorIds)
            ->orderByDesc('log_at')
            ->first();
        
        if ($recentlyActiveFloodSensor) {
            switch ($recentlyActiveFloodSensor->water_level) {
                case 1:
                    $this->bgColor1 = 'primary';
                    $this->bgColor2 = 'secondary';
                    $this->bgColor3 = 'secondary';
                    $this->bgColor4 = 'secondary';
                    $this->bgColor5 = 'secondary';
                    $this->bgColor6 = 'secondary';
                    $this->textColor1 = 'white';
                    $this->textColor2 = 'dark';
                    $this->textColor3 = 'dark';
                    $this->textColor4 = 'dark';
                    $this->textColor5 = 'dark';
                    $this->textColor6 = 'dark';
                    break;
                case 2:
                    $this->bgColor1 = 'primary';
                    $this->bgColor2 = 'primary';
                    $this->bgColor3 = 'secondary';
                    $this->bgColor4 = 'secondary';
                    $this->bgColor5 = 'secondary';
                    $this->bgColor6 = 'secondary';
                    $this->textColor1 = 'white';
                    $this->textColor2 = 'white';
                    $this->textColor3 = 'dark';
                    $this->textColor4 = 'dark';
                    $this->textColor5 = 'dark';
                    $this->textColor6 = 'dark';
                    break;
                case 3:
                    $this->bgColor1 = 'warning';
                    $this->bgColor2 = 'warning';
                    $this->bgColor3 = 'warning';
                    $this->bgColor4 = 'secondary';
                    $this->bgColor5 = 'secondary';
                    $this->bgColor6 = 'secondary';
                    $this->textColor1 = 'white';
                    $this->textColor2 = 'white';
                    $this->textColor3 = 'white';
                    $this->textColor4 = 'dark';
                    $this->textColor5 = 'dark';
                    $this->textColor6 = 'dark';
                    break;
                case 4:
                    $this->bgColor1 = 'warning';
                    $this->bgColor2 = 'warning';
                    $this->bgColor3 = 'warning';
                    $this->bgColor4 = 'warning';
                    $this->bgColor5 = 'secondary';
                    $this->bgColor6 = 'secondary';
                    $this->textColor1 = 'white';
                    $this->textColor2 = 'white';
                    $this->textColor3 = 'white';
                    $this->textColor4 = 'white';
                    $this->textColor5 = 'dark';
                    $this->textColor6 = 'dark';
                    break;
                case 5:
                    $this->bgColor1 = 'danger';
                    $this->bgColor2 = 'danger';
                    $this->bgColor3 = 'danger';
                    $this->bgColor4 = 'danger';
                    $this->bgColor5 = 'danger';
                    $this->bgColor6 = 'secondary';
                    $this->textColor1 = 'white';
                    $this->textColor2 = 'white';
                    $this->textColor3 = 'white';
                    $this->textColor4 = 'white';
                    $this->textColor5 = 'white';
                    $this->textColor6 = 'dark';
                    break;
                case 6:
                    $this->bgColor1 = 'danger';
                    $this->bgColor2 = 'danger';
                    $this->bgColor3 = 'danger';
                    $this->bgColor4 = 'danger';
                    $this->bgColor5 = 'danger';
                    $this->bgColor6 = 'danger';
                    $this->textColor1 = 'white';
                    $this->textColor2 = 'white';
                    $this->textColor3 = 'white';
                    $this->textColor4 = 'white';
                    $this->textColor5 = 'white';
                    $this->textColor6 = 'white';
                    break;
                default:
                    $this->bgColor1 = 'secondary';
                    $this->bgColor2 = 'secondary';
                    $this->bgColor3 = 'secondary';
                    $this->bgColor4 = 'secondary';
                    $this->bgColor5 = 'secondary';
                    $this->bgColor6 = 'secondary';
                    $this->textColor1 = 'dark';
                    $this->textColor2 = 'dark';
                    $this->textColor3 = 'dark';
                    $this->textColor4 = 'dark';
                    $this->textColor5 = 'dark';
                    $this->textColor6 = 'dark';
                    break;
            }
        } else {
            $this->bgColor1 = 'secondary';
            $this->bgColor2 = 'secondary';
            $this->bgColor3 = 'secondary';
            $this->bgColor4 = 'secondary';
            $this->bgColor5 = 'secondary';
            $this->bgColor6 = 'secondary';
            $this->textColor1 = 'dark';
            $this->textColor2 = 'dark';
            $this->textColor3 = 'dark';
            $this->textColor4 = 'dark';
            $this->textColor5 = 'dark';
            $this->textColor6 = 'dark';
        }
    }

    public function refresh() {
        $this->getFloodLevelColor();
    }

    public function render()
    {
        $sensorIds = Sensor::select('id')
            ->where('sensor_group_id', $this->sensorGroup->id)
            ->where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION)
            ->pluck('id');

        $recentlyActiveWeatherStation = SensorLog::whereIn('sensor_id', $sensorIds)
            ->orderByDesc('log_at')->first();

        return view('livewire.sensor-group.sensor-group-dashboard', 
            compact('recentlyActiveWeatherStation'));
    }
}
