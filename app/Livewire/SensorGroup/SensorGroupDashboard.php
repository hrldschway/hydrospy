<?php

namespace App\Livewire\SensorGroup;

use App\Models\Sensor;
use App\Models\SensorGroup;
use App\Models\SensorLog;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class SensorGroupDashboard extends Component
{
    use LivewireAlert;

    public $sensorGroup;

    public function mount($sensorGroupId)
    {
        $this->sensorGroup = SensorGroup::find($sensorGroupId);
        $this->getSensors();
    }

    public function getSensorLogs($sensorId)
    {
        return SensorLog::where('sensor_id', $sensorId);
    }

    public function refresh() {
        $this->getSensors();
    }

    public function getSensors()
    {
        $sensorIds = Sensor::select('id')
            ->where('sensor_group_id', $this->sensorGroup->id)
            ->pluck('id');

        return Sensor::whereIn('id', $sensorIds)
            ->whereHas('sensorLogs', function ($query) {
                $query->orderByDesc('created_at');
            });
    }

    public function render()
    {
        $sensors = $this->getSensors()->get();

        return view('livewire.sensor-group.sensor-group-dashboard', 
            compact(
                'sensors'
            )
        );
    }
}
