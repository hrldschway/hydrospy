<?php

namespace App\Livewire\Evacuation;

use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Evacuation;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class EvacuationFormModal extends ModalComponent
{
    use LivewireAlert;

    public $evacuationId;
    public $evacuation;
    public $user;
    public $modalId = 'evacuation-form-modal';
    public $name, $capacity, $street, $latitude, $longitude;
    public $provinceId, $cityId, $barangayId;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required', Rule::unique('evacuations', 'name')
                ->ignore($this->evacuationId ?? null)],
            'capacity' => ['bail', 'nullable'],
            'street' => ['bail', 'required'],
            'latitude' => ['bail', 'required', 'numeric', 'between:-90,90'],
            'longitude' => ['bail', 'required', 'numeric', 'between:-180,180']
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

    public function mount($evacuationId = null)
    {
        $this->evacuationId = $evacuationId;
        $this->evacuation = Evacuation::find($evacuationId);
        $this->user = Auth::user();

        if ($this->evacuationId) {
            $this->name = $this->evacuation->name;
            $this->capacity = $this->evacuation->capacity;
            $this->street = $this->evacuation->street;
            $this->latitude = $this->evacuation->latitude;
            $this->longitude = $this->evacuation->longitude;
            $this->provinceId = $this->evacuation->province_id;
            $this->cityId = $this->evacuation->city_id;
            $this->barangayId = $this->evacuation->barangay_id;
        } else {
            if ($this->user->province_id) {
                $this->provinceId = $this->user->province_id;
            }
    
            if ($this->user->city_id) {
                $this->cityId = $this->user->city_id;
            }
    
            if ($this->user->barangay_id) {
                $this->barangayId = $this->user->barangay_id;
            }
        }
    }

    public function getSelectedProvince($value)
    {
        $this->provinceId = $this->user->province_id ?? Arr::get($value, 'selectedProvince');
        $this->dispatch('updateProvinceId', ['provinceId' => Arr::get($value, 'selectedProvince')])
            ->to(SelectMunicipality::class);
    }

    public function getSelectedCity($value)
    {
        $this->cityId = $this->user->city_id ?? Arr::get($value, 'selectedCity');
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

    public function save()
    {
        $this->validate();
        $user = $this->user;

        $statusMessage = $this->evacuationId
            ? 'The evacuation was updated.'
            : 'The evacuation was created.';

        Evacuation::updateOrCreate(['id' => $this->evacuationId], [
            'name' => $this->name,
            'capacity' => $this->capacity,
            'street' => $this->street,
            'province_id' => $user->province_id != null ? $user->province_id : $this->provinceId,
            'city_id' => $user->city_id != null ? $user->city_id : $this->cityId,
            'barangay_id' => $user->barangay_id != null ? $user->barangay_id : $this->barangayId,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ]);

        $this->dispatch('refreshDatatable')->to(EvacuationDatatable::class);
        $this->dispatch('refresh')->to(EvacuationDetails::class);

        $this->closeModal();
        $this->alert(
            'success',
            '',
            [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $statusMessage,
            ]
        );
    }

    public function render()
    {
        return view('livewire.evacuation.evacuation-form-modal');
    }
}
