<?php

namespace App\Livewire\Sensor;

use App\Enums\FeaturesType;
use App\Enums\SensorTypeEnum;
use App\Enums\WeatherParameterType;
use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Sensor;
use App\Models\WeatherConfiguration;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class SensorFormModal extends ModalComponent
{
  use LivewireAlert, WithPagination;

  public $sensorId, $modalId = 'sensor-form-modal';
  public $code, $type, $provinceId, $cityId, $barangayId, $endUser,
    $street, $dateInstalled, $warranty, $features, $latitude, $longitude;

  protected function rules()
  {
    return [
      'code' => ['bail', 'required', Rule::unique('sensors', 'code')
        ->ignore($this->sensorId ?? null)],
      'type' => ['bail', 'required'],
      'endUser' => ['bail', 'required'],
      'street' => ['bail', 'required'],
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

  public static function modalMaxWidth(): string
  {
    return '4xl';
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
    if ($this->barangayId !== Arr::get($value, 'selectedBarangay')) {
      $this->reset(['street']);
    }
    $this->barangayId = Arr::get($value, 'selectedBarangay');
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

    $sensor = Sensor::updateOrCreate(['id' => $this->sensorId], [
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
    ]);

    if (!$this->sensorId && $validated['type'] == SensorTypeEnum::AUTOMATED_WEATHER_STATION) {
      $weatherParameterTypes = WeatherParameterType::getValues();
      $order = 1;

      foreach ($weatherParameterTypes as $weatherParameterType) {
        $weatherConfiguration = new WeatherConfiguration();
        $weatherConfiguration->sensor_id = $sensor->id;
        $weatherConfiguration->name = $weatherParameterType;    
        $weatherConfiguration->is_displayed = !in_array($weatherParameterType, [
          WeatherParameterType::WATER_LEVEL,
          WeatherParameterType::UV_INDEX,
          WeatherParameterType::SOLAR_IRRADIANCE,
        ]);
        $weatherConfiguration->order = $order;
        $weatherConfiguration->save();

        $order++;
      }
    }

    $this->dispatch('refreshDatatable')->to(SensorDatatable::class);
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
    if ($sensor = Sensor::find($this->sensorId)) {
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
