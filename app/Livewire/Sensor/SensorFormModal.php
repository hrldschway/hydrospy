<?php

namespace App\Livewire\Sensor;

use App\Enums\FeaturesType;
use App\Enums\SensorTypeEnum;
use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Sensor;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;

class SensorFormModal extends ModalComponent
{
  use LivewireAlert, WithPagination;

  public $sensorId, $modalId = 'sensor-form-modal';
  public $code, $type, $provinceId, $cityId, $barangayId, $endUser,
    $address, $dateInstalled, $warranty, $features, $latitude, $longitude;

  protected function rules()
  {
    return [
      'code' => ['bail', 'required', Rule::unique('sensors', 'code')
        ->ignore($this->sensor->id ?? null)],
      'type' => ['bail', 'required'],
      'endUser' => ['bail', 'required'],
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
      'refresh' => '$refresh',
      'selectedProvinceChanged' => 'getSelectedProvince',
      'selectedCityChanged' => 'getSelectedCity',
      'selectedBarangayChanged' => 'getSelectedBarangay'
    ];
  }

  public function getSelectedProvince($value)
  {
    $this->provinceId = Arr::get($value, 'selectedProvince');
    $this->dispatch('updateProvinceId', ['provinceId' => Arr::get($value, 'selectedProvince')])
      ->to(SelectMunicipality::class);
  }

  public function getSelectedCity($value)
  {
    $this->cityId = Arr::get($value, 'selectedCity');
    $this->dispatch('updateCityId', ['cityId' => Arr::get($value, 'selectedCity')])
      ->to(SelectBarangay::class);
  }

  public function getSelectedBarangay($value)
  {
    $this->barangayId = Arr::get($value, 'selectedBarangay');
  }

  public function mount($sensorId = null)
  {
    $this->sensorId = $sensorId;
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
      'end_user' => $validated['endUser'],
      'province_id' => Province::select('id')->where('province_id', $this->provinceId)->pluck('id')->first(),
      'city_id' => City::select('id')->where('city_id', $this->cityId)->pluck('id')->first(),
      'barangay_id' => (int) $this->barangayId,
      'address' => $validated['address'],
      'date_installed' => Carbon::parse($validated['dateInstalled'])->format('Y-m-d'),
      'warranty' => $validated['warranty'],
      'features' => $validated['features'],
      'latitude' => $validated['latitude'],
      'longitude' => $validated['longitude'],
    ]);

    $this->dispatch('sensor-saved');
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

    return view('livewire.sensor.sensor-form-modal', compact(
      'sensorTypes',
      'featuresTypes'
    ));
  }
}
