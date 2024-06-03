<?php

namespace App\Livewire\Sensor;

use App\Enums\SensorTypeEnum;
use LivewireUI\Modal\ModalComponent;

class SensorFormModal extends ModalComponent
{
  public $sensorId;
  public $code, $type, $municipality, $owner, $address, $coordinates;

  protected function rules()
  {
    return [
      'code' => ['bail', 'required', 'unique:sensors,code'],
      'type' => ['bail', 'required'],
      // 'municipality' => ['bail', 'required'],
      // 'owner' => ['bail', 'nullable'],
      // 'address' => ['bail', 'required'],
      // 'coordinates' => ['bail', 'nullable']
    ];
  }

  protected function getListeners()
  {
    return [];
  }

  public function save()
  {
    $validated = $this->validate();
    dump($validated);
  }

  public function mount($sensorId = null)
  {
    $this->sensorId = $sensorId;
  }

  public static function modalMaxWidth(): string
  {
    return '3xl';
  }

  public function render()
  {
    $sensorTypes = SensorTypeEnum::getValues();
    return view('livewire.sensor.sensor-form-modal', compact('sensorTypes'));
  }
}
