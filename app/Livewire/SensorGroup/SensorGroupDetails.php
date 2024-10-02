<?php

namespace App\Livewire\SensorGroup;

use App\Models\Sensor;
use App\Models\SensorGroup;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class SensorGroupDetails extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $sensorGroup;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachSensor'
        ];
    }

    public function mount($sensorGroupId)
    {
        $this->sensorGroup = SensorGroup::find($sensorGroupId);
    }

    public function detach(Sensor $sensor)
    {
        $this->alert('warning', 'Detach Sensor', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachSensor',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['sensor' => $sensor->id]
        ]);
    }
  
    public function detachSensor($data)
    {
        if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
            $sensor->sensor_group_id = null;
            $sensor->save();
    
            return $this->alert('success', 'Sensor was successfully detached.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function render()
    {
        $sensors = Sensor::where('sensor_group_id', $this->sensorGroup->id)
            ->orderBy('id')->paginate();

        return view('livewire.sensor-group.sensor-group-details', 
            compact('sensors'));
    }
}
