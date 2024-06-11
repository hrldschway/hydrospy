<?php

namespace App\Livewire\Sensor\Columns;

use App\Models\Sensor;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Actions extends Component
{
    use LivewireAlert;

    public $sensor;

    protected function getListeners()
    {
        return [
            'deleteSensor'
        ];
    }

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function delete(Sensor $sensor)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Sensor' . ' ' . $sensor->code,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSensor',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['sensor' => $sensor->id]
        ]);
    }

    public function deleteSensor($data)
    {
        if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
            $sensor->delete();

            $this->dispatch('sensor-saved');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The sensor has been deleted.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.sensor.columns.actions');
    }
}
