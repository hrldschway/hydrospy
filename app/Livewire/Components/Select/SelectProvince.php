<?php

namespace App\Livewire\Components\Select;

use Livewire\Component;
use Yajra\Address\Entities\Province;

class SelectProvince extends Component
{
  public $dropdownParent, $dispatchParent, $rootClass, $validator;
  public $selectedProvince, $selectedProvinceLabel;

  public function getListeners()
  {
    return [
      'selectedProvince' => $this->validator
    ];
  }

  public function updatedSelectedProvince($value)
  {
    $this->dispatch('selectedProvinceChanged', ['selectedProvince' => $value])->to($this->dispatchParent);
  }

  public function mount($dropdownParent, $dispatchParent, $selectedProvince = null, $rootClass = null)
  {
    $this->dropdownParent = $dropdownParent;
    $this->dispatchParent = $dispatchParent;
    $this->rootClass = $rootClass;
    $this->selectedProvince = $selectedProvince;
    $this->selectedProvinceLabel = Province::select('name')
      ->where('id', $selectedProvince)->pluck('name')->first();
  }

  public function render()
  {
    return view('livewire.components.select.select-province');
  }
}
