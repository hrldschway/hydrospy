<?php

namespace App\Livewire\Sensor;

use App\Enums\FeaturesType;
use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class SensorFormModal extends ModalComponent
{
	use LivewireAlert, WithPagination;

	public $sensorId;
	public $code, $type, $municipality, $owner, $address,
		$dateInstalled, $warranty, $features, $latitude, $longitude;

	protected function rules()
	{
		return [
			'code' => ['bail', 'required', Rule::unique('sensors', 'code')
            	->ignore($this->sensorId ?? null)],
			'type' => ['bail', 'required'],
			'municipality' => ['bail', 'required'],
			'owner' => ['bail', 'required'],
			'address' => ['bail', 'required'],
			'dateInstalled' => ['bail', 'required', 'date'],
			'warranty' => ['bail', 'required', 'numeric', 'gt:0'],
			'features' => ['bail', 'required'],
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

	public function mount($sensorId = null)
	{
		$this->sensorId = $sensorId;
		$this->latitude = 0;
		$this->longitude = 0;
		if ($this->sensorId) {
			$sensor = Sensor::find($sensorId);
			$this->code = $sensor->code;
			$this->type = $sensor->type;
			$this->owner = $sensor->owner;
			$this->municipality = $sensor->municipality;
			$this->address = $sensor->address;
			$this->dateInstalled = Carbon::parse($sensor->date_installed)->format('Y-m-d');
			$this->warranty = $sensor->warranty;
			$this->features = $sensor->features;
			$this->latitude = $sensor->latitude;
			$this->longitude = $sensor->longitude;
		}
	}

	public function updatedLatitude($value)
	{
		if ($value == '') {
			$this->latitude = 0;
		}
	}

	public function updatedLongitude($value)
	{
		if ($value == '') {
			$this->longitude = 0;
		}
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
			'date_installed' => Carbon::parse($validated['dateInstalled'])->format('Y-m-d'),
			'warranty' => $validated['warranty'],
			'features' => $validated['features'],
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

	public static function modalMaxWidth(): string
	{
		return '4xl';
	}

	public function render()
	{
		$sensorTypes = SensorTypeEnum::getValues();
		$featuresTypes = FeaturesType::getValues();

		return view('livewire.sensor.sensor-form-modal', 
			compact(
				'sensorTypes',
				'featuresTypes'
			)
		);
	}
}
