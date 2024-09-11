<?php

namespace App\Livewire\Components\Select;

use Livewire\Component;

class SelectProvince extends Component
{
  public $dropdownParent, $dispatchParent, $rootClass, $validator;
  public $selectedProvince;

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
    $this->selectedProvince = $selectedProvince;
    $this->rootClass = $rootClass;
  }

  public function render()
  {
    return view('livewire.components.select.select-province');
  }
}
