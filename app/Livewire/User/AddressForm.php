<?php

namespace App\Livewire\User;

use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AddressForm extends ModalComponent
{
    use LivewireAlert;

    public $user; 
    public $modalId = 'address-form';
    public $provinceId, $cityId, $barangayId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'selectedProvinceChanged' => 'getSelectedProvince',
            'selectedCityChanged' => 'getSelectedCity',
            'selectedBarangayChanged' => 'getSelectedBarangay'
        ];
    }

    public function mount($userId)
    {
        $this->user = User::find($userId);

        if ($this->user->province_id != null) {
            $this->provinceId = $this->user->province_id;
        }

        if ($this->user->city_id != null) {
            $this->cityId = $this->user->city_id;
        }

        if ($this->user->barangay_id != null) {
            $this->barangayId = $this->user->barangay_id;
        }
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

    public function save()
    {
        $statusMessage = $this->user->address != null ?
            'The user address was successfully updated.' :
            'The user address was successfully added.';

        User::updateOrCreate(['id' => $this->user->id], [
            'province_id' => $this->provinceId != null ? $this->provinceId : null,
            'city_id' => $this->cityId != null ? $this->cityId : null,
            'barangay_id' => $this->barangayId != null  ? $this->barangayId : null
        ]);
    
        $this->dispatch('refresh');
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.user.address-form');
    }
}
