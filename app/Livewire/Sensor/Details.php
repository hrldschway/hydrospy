<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert;

    public $sensor;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'pinSensor',
            'unpinSensor'
        ];
    }

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function pin(Sensor $sensor) 
    {
        $this->alert('warning', 'Pin to Dashboard', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Pinning this sensor will unpin the other one. Are you sure you want to proceed?',
            'showConfirmButton' => true,
            'onConfirmed' => 'pinSensor',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['sensor' => $sensor->id]
        ]);
    }

    public function pinSensor($data)
    {
        if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
            $user = User::find(auth()->user()->id);
            $user->pinned_sensor_id = $sensor->id;
            $user->save();

            $this->dispatch('refresh');

            return $this->alert('success', 'The sensor was successfully pinned to the dashboard.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function unpin(Sensor $sensor) 
    {
        $this->alert('warning', 'Unpin to Dashboard', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to unpin this sensor?',
            'showConfirmButton' => true,
            'onConfirmed' => 'unpinSensor',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['sensor' => $sensor->id]
        ]);
    }

    public function unpinSensor($data)
    {
        if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
            $user = User::find(auth()->user()->id);
            $user->pinned_sensor_id = null;
            $user->save();

            $this->dispatch('refresh');

            return $this->alert('success', 'The sensor was successfully unpinned from the dashboard.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }
    
    public function render()
    {
        return view('livewire.sensor.details');
    }
}
