<?php

namespace App\Components;

use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Spatie\LivewireWizard\Components\StepComponent;
use Exception;

class UserAddressComponent extends StepComponent
{
  use LivewireAlert;

  public $modalId = 'user-address-component';
  public $street, $provinceId, $cityId, $barangayId;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh',
      'selectedProvinceChanged' => 'getSelectedProvince',
      'selectedCityChanged' => 'getSelectedCity',
      'selectedBarangayChanged' => 'getSelectedBarangay'
    ];
  }

  public function rules()
  {
    return [
      'street' => ['nullable'],
      'provinceId' => ['bail', 'required', 'exists:provinces,id'],
      'cityId' => ['bail', 'required', 'exists:cities,id'],
      'barangayId' => ['bail', 'required', 'exists:barangays,id']
    ];
  }

  protected function messages()
  {
    return [
      'provinceId.required' => 'Select a province.',
      'cityId.required' => 'Select a city / municipality.',
      'barangayId.required' => 'Select a barangay.',
      'provinceId.exists' => 'Provide a valid province.',
      'cityId.exists' => 'Provide a valid city / municipality.',
      'selectedBarangay.exists' => 'Provide a valid barangay.'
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
    if ($this->barangayId !== Arr::get($value, 'selectedBarangay')) {
      $this->reset(['street']);
    }
    $this->barangayId = Arr::get($value, 'selectedBarangay');
  }

  public function submit()
  {
    $this->validate();

    try {
      DB::beginTransaction();
      $userInfo = $this->state()->forStepClass(UserInfoComponent::class);

      $user = User::firstOrNew(
        ['email' => Arr::get($userInfo, 'email')],
        [
          'name' => Arr::get($userInfo, 'name'),
          'email' => Arr::get($userInfo, 'email'),
          'password' => Hash::make(Arr::get($userInfo, 'password')),
          'street' => $this->street,
          'barangay_id' => $this->barangayId,
          'city_id' => $this->cityId,
          'province_id' => $this->provinceId
        ]
      );
      $user->save();
      DB::commit();

      $this->nextStep();
    } catch (Exception $e) {
      DB::rollBack();
      throw ($e);
    }
  }

  public function stepInfo(): array
  {
    return [
      'label' => 'Address',
    ];
  }

  public function render()
  {
    return view('components.register-user-wizard.steps.user-address');
  }
}
