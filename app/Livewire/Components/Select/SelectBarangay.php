<?php

namespace App\Livewire\Components\Select;

use Illuminate\Support\Arr;
use Livewire\Component;

class SelectBarangay extends Component
{
  public $cityId, $dropdownParent, $dispatchParent, $rootClass;
  public $selectedBarangay;

  public function getListeners()
  {
    return [
      'refresh' => '$refresh',
      'updateCityId'
    ];
  }

  public function rules()
  {
    return [
      'selectedBarangay' => ['required' => 'exists:barangays,id']
    ];
  }

  public function updateCityId($value)
  {
    $this->cityId = Arr::get($value, 'cityId');
    $this->dispatch('rerender-select-barangay');
  }

  public function updatedSelectedBarangay($value)
  {
    $this->dispatch('selectedBarangayChanged', ['selectedBarangay' => $value])
      ->to($this->dispatchParent);
  }

  public function mount($dropdownParent, $dispatchParent, $rootClass, $cityId = null)
  {
    $this->dropdownParent = $dropdownParent;
    $this->dispatchParent = $dispatchParent;
    $this->rootClass = $rootClass;
    $this->cityId = $cityId;
  }

  public function render()
  {
    return view('livewire.components.select.select-barangay');
  }
}
