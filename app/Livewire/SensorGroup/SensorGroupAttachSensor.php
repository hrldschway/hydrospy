<?php

namespace App\Livewire\SensorGroup;

use App\Models\Sensor;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SensorGroupAttachSensor extends ModalComponent
{
    use LivewireAlert;

    public $sensorGroupId;
    public $selectedItems;

    public function mount($sensorGroupId)
    {
        $this->sensorGroupId = $sensorGroupId;
    }

    public function save()
    {
        $sensors = Sensor::whereIn('id', $this->selectedItems)->get();
        
        foreach ($sensors as $sensor) {
            $sensor->sensor_group_id = $this->sensorGroupId;
            $sensor->save();
        }

        $this->dispatch('refresh')->to(SensorGroupDetails::class);

        $this->closeModal();
        $this->alert('success', '', 
            [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The selected items was successfully attached to Sensor Group.',
            ]
        );
    }

    public function render()
    {
        return view('livewire.sensor-group.sensor-group-attach-sensor');
    }
}
