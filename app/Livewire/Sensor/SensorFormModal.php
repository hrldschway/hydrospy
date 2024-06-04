<?php

namespace App\Livewire\Sensor;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class SensorFormModal extends ModalComponent
{
	use LivewireAlert, WithPagination;

	public $sensorId;
	public $code, $type, $municipality, $owner, $address, $latitude, $longitude;

	protected function rules()
	{
		return [
			'code' => ['bail', 'required', Rule::unique('sensors', 'code')
            ->ignore($this->sensorId ?? null)],
			'type' => ['bail', 'required'],
			'municipality' => ['bail', 'required'],
			'owner' => ['bail', 'required'],
			'address' => ['bail', 'required'],
			'latitude' => ['bail', 'nullable', 'numeric', 'between:-90,90'],
			'longitude' => ['bail', 'nullable', 'numeric', 'between:-180,180']
		];
	}

	protected function getListeners()
	{
		return [
			'refresh' => '$refresh'
		];
	}

	public function save()
	{
		$validated = $this->validate();

		$statusMessage = $this->sensorId ? 
		'The sensor was successfully updated.' : 
		'The sensor was successfully created.';
		
		Sensor::updateOrCreate(['id' => $this->sensorId], [
			'code' => $validated['code'],
			'type' => $validated['type'],
			'owner' => $validated['owner'],
			'municipality' => $validated['municipality'],
			'address' => $validated['address'],
			'latitude' => $validated['latitude'],
			'longitude' => $validated['longitude'],
		]);

		$this->dispatch('refresh-datatable');
		$this->closeModal();
		$this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
	}

	public function mount($sensorId = null)
	{
		$this->sensorId = $sensorId;
		if ($this->sensorId) {
			$sensor = Sensor::find($sensorId);
			$this->code = $sensor->code;
			$this->type = $sensor->type;
			$this->owner = $sensor->owner;
			$this->municipality = $sensor->municipality;
			$this->address = $sensor->address;
			$this->latitude = $sensor->latitude;
			$this->longitude = $sensor->longitude;
		}
	}

	public static function modalMaxWidth(): string
	{
		return '2xl';
	}

	public function render()
	{
		$sensorTypes = SensorTypeEnum::getValues();

		return view('livewire.sensor.sensor-form-modal', 
			compact('sensorTypes'));
	}
}
