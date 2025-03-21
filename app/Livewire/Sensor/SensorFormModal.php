<?php

namespace App\Livewire\Sensor;

use App\Enums\FeaturesType;
use App\Enums\SensorTypeEnum;
use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Sensor;
use App\Services\SensorService;
use BenSampo\Enum\Rules\EnumValue;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class SensorFormModal extends ModalComponent
{
  use LivewireAlert, WithPagination;

  public ?int $sensorId = null;
  public string $modalId = 'sensor-form-modal';

  public ?string $code = null;
  public ?string $type = null;
  public ?int $provinceId = null;
  public ?int $cityId = null;
  public ?int $barangayId = null;
  public ?string $endUser = null;
  public ?string $street = null;
  public ?string $dateInstalled = null;
  public ?int $warranty = null;
  public $features = null;
  public float|int|null $latitude = null;
  public float|int|null $longitude = null;

  protected function rules(): array
  {
    return [
      'code' => ['bail', 'required', Rule::unique('sensors', 'code')->ignore($this->sensorId)],
      'type' => ['bail', 'required', new EnumValue(SensorTypeEnum::class)],
      'endUser' => ['bail', 'required'],
      'street' => ['bail', 'required'],
      'dateInstalled' => ['bail', 'required', 'date'],
      'warranty' => ['bail', 'required', 'numeric', 'gt:0'],
      'features' => ['bail', 'required'],
      'latitude' => ['bail', 'nullable', 'numeric', 'between:-90,90'],
      'longitude' => ['bail', 'nullable', 'numeric', 'between:-180,180'],
    ];
  }

  protected function getListeners(): array
  {
    return [
      'refresh' => '$refresh',
      'selectedProvinceChanged' => 'getSelectedProvince',
      'selectedCityChanged' => 'getSelectedCity',
      'selectedBarangayChanged' => 'getSelectedBarangay',
    ];
  }

  public static function modalMaxWidth(): string
  {
    return '4xl';
  }

  public function getSelectedProvince(array $value): void
  {
    $this->provinceId = (int) Arr::get($value, 'selectedProvince');
    $this->dispatch('updateProvinceId', ['provinceId' => $this->provinceId])
      ->to(SelectMunicipality::class);
  }

  public function getSelectedCity(array $value): void
  {
    $this->cityId = (int) Arr::get($value, 'selectedCity');
    $this->dispatch('updateCityId', ['cityId' => $this->cityId])
      ->to(SelectBarangay::class);
  }

  public function getSelectedBarangay(array $value): void
  {
    $selectedBarangay = (int) Arr::get($value, 'selectedBarangay');

    if ($this->barangayId !== $selectedBarangay) {
      $this->reset('street');
    }

    $this->barangayId = $selectedBarangay;
  }

  public function updatedLatitude($value): void
  {
    $this->latitude = $value === '' ? 0 : (float) $value;
  }

  public function updatedLongitude($value): void
  {
    $this->longitude = $value === '' ? 0 : (float) $value;
  }

  public function save(SensorService $sensorService): void
  {
    $validated = $this->validate();

    $attributes = [
      'code' => $validated['code'],
      'type' => $validated['type'],
      'end_user' => $validated['endUser'],
      'province_id' => $this->provinceId,
      'city_id' => $this->cityId,
      'barangay_id' => (int) $this->barangayId,
      'street' => $validated['street'],
      'date_installed' => Carbon::parse($validated['dateInstalled'])->format('Y-m-d'),
      'warranty' => $validated['warranty'],
      'features' => $validated['features'],
      'latitude' => $validated['latitude'],
      'longitude' => $validated['longitude'],
    ];

    $sensorService->createOrUpdateSensor($attributes, $this->sensorId);

    $this->dispatch('refreshDatatable')->to(SensorDatatable::class);
    $this->closeModal();

    $this->alert('success', '', [
      'position' => 'center',
      'timer' => 3000,
      'toast' => false,
      'text' => $this->sensorId
        ? 'The sensor was successfully updated.'
        : 'The sensor was successfully created.',
    ]);
  }

  public function mount(?int $sensorId = null): void
  {
    $this->sensorId = $sensorId;

    if (!$sensorId || !$sensor = Sensor::find($sensorId)) {
      return;
    }

    $this->code = $sensor->code;
    $this->type = $sensor->type;
    $this->provinceId = $sensor->province_id;
    $this->cityId = $sensor->city_id;
    $this->barangayId = $sensor->barangay_id;
    $this->endUser = $sensor->end_user;
    $this->street = $sensor->street;
    $this->dateInstalled = $sensor->date_installed;
    $this->warranty = $sensor->warranty;
    $this->features = $sensor->features;
    $this->latitude = $sensor->latitude;
    $this->longitude = $sensor->longitude;
  }

  public function render()
  {
    return view('livewire.sensor.sensor-form-modal', [
      'sensorTypes' => SensorTypeEnum::getValues(),
      'featuresTypes' => FeaturesType::getValues(),
    ]);
  }
}
