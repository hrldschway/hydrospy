<?php

namespace App\Livewire\Components\Select;

use Illuminate\Support\Arr;
use Livewire\Component;

class SelectMunicipality extends Component
{
  public $dropdownParent, $dispatchParent, $rootClass, $validator, $provinceId;
  public $selectedMunicipality;

  public function getListeners()
  {
    return [
      'refresh' => '$refresh',
      'updateProvinceId'
    ];
  }

  public function rules()
  {
    return [
      'selectedMunicipality' => ['required', 'exists:cities,id']
    ];
  }

  public function updateProvinceId($eventParams)
  {
    $this->provinceId = Arr::get($eventParams, 'provinceId');
    $this->dispatch('rerender-select-city');
  }

  public function updatedSelectedMunicipality($value)
  {
    $this->dispatch('selectedCityChanged', ['selectedCity' => $value])->to($this->dispatchParent);
  }

  public function mount($dropdownParent, $dispatchParent, $rootClass, $provinceId = null)
  {
    $this->dropdownParent = $dropdownParent;
    $this->dispatchParent = $dispatchParent;
    $this->rootClass = $rootClass;
    $this->provinceId = $provinceId;
  }

  public function render()
  {
    return view('livewire.components.select.select-municipality');
  }
}
