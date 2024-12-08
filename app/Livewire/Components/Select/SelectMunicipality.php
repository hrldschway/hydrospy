<?php

namespace App\Livewire\Components\Select;

use Illuminate\Support\Arr;
use Livewire\Component;
use Yajra\Address\Entities\City;

class SelectMunicipality extends Component
{
  public $dropdownParent, $dispatchParent, $rootClass, $validator, $provinceId;
  public $selectedMunicipality, $selectedMunicipalityLabel;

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
    if ($this->provinceId !== Arr::get($eventParams, 'provinceId')) {
      $this->reset(['selectedMunicipality', 'selectedMunicipalityLabel']);
    }
    $this->provinceId = Arr::get($eventParams, 'provinceId');
    $this->dispatch('rerender-select-city');
  }

  public function updatedSelectedMunicipality($value)
  {
    $this->dispatch('selectedCityChanged', ['selectedCity' => $value])->to($this->dispatchParent);
  }

  public function mount($dropdownParent, $dispatchParent, $rootClass = null, $provinceId = null, $selectedMunicipality = null)
  {
    $this->dropdownParent = $dropdownParent;
    $this->dispatchParent = $dispatchParent;
    $this->rootClass = $rootClass;
    $this->provinceId = $provinceId;
    $this->selectedMunicipality = $selectedMunicipality;
    $this->selectedMunicipalityLabel = City::select('name')
      ->where('id', $selectedMunicipality)->pluck('name')->first();
  }

  public function render()
  {
    return view('livewire.components.select.select-municipality');
  }
}
