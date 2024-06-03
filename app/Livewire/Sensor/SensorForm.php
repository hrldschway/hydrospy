<?php

namespace App\Livewire\Sensor;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use LivewireUI\Modal\ModalComponent;

class SensorForm extends ModalComponent
{
  public $sensorId;
  public $code, $type;

  protected function rules()
  {
    return [
      'code' => ['bail', 'required', 'unique:sensors,code,' . $this->sensorId],
      'type' => ['bail', 'required', Rule::in(SensorTypeEnum::getValues())]
    ];
  }

  protected function getListeners()
  {
    return [
      'delete_sensor' => 'deleteSensor',
      'update_sensor' => 'updateSensor',
      'new_sensor' => 'hydrate',
    ];
  }

  public function submit()
  {
    $this->validate();

    DB::transaction(function () {
      $editMode = $this->sensorId ? true : false;

      $sensor = Sensor::find($this->sensorId) ?? new Sensor();
      $sensor->code = $this->code;
      $sensor->type = $this->type;
      $sensor->save();

      if ($editMode) {
        $this->dispatch('success', __('Sensor updated!'));
      } else {
        $this->dispatch('success', __('Sensor craeted!'));
      }
    });

    $this->reset();
  }

  public function updateSensor($id)
  {
    if ($sensor = Sensor::find($id)) {
      $this->sensorId = $sensor->id;
      $this->code = $sensor->code;
      $this->type = $sensor->type;
    }
  }

  public function hydrate()
  {
    $this->resetErrorBag();
    $this->resetValidation();
    $this->reset();
  }

  public function mount()
  {
    $this->type = SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM;
  }

  public function render()
  {
    $sensorTypes = SensorTypeEnum::getValues();
    return view('livewire.sensor.sensor-form', compact('sensorTypes'));
  }
}
