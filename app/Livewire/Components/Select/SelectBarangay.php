<?php

namespace App\Livewire\Components\Select;

use Illuminate\Support\Arr;
use Livewire\Component;
use Yajra\Address\Entities\Barangay;

class SelectBarangay extends Component
{
  public $cityId, $dropdownParent, $dispatchParent, $rootClass;
  public $selectedBarangay, $selectedBarangayLabel;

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
    if ($this->cityId !== Arr::get($value, 'cityId')) {
      $this->reset(['selectedBarangay', 'selectedBarangayLabel']);
    }
    $this->cityId = Arr::get($value, 'cityId');
    $this->dispatch('rerender-select-barangay');
  }

  public function updatedSelectedBarangay($value)
  {
    $this->dispatch('selectedBarangayChanged', ['selectedBarangay' => $value])
      ->to($this->dispatchParent);
  }

  public function mount($dropdownParent, $dispatchParent, $rootClass = null, $cityId = null, $selectedBarangay = null)
  {
    $this->dropdownParent = $dropdownParent;
    $this->dispatchParent = $dispatchParent;
    $this->rootClass = $rootClass;
    $this->cityId = $cityId;
    $this->selectedBarangay = $selectedBarangay;
    $this->selectedBarangayLabel = Barangay::select('name')
      ->where('id', $selectedBarangay)->pluck('name')->first();
  }

  public function render()
  {
    return view('livewire.components.select.select-barangay');
  }
}
