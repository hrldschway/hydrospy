<?php

namespace App\Livewire\Agency;

use App\Enums\AgencyType;
use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Agency;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AgencyFormModal extends ModalComponent
{
    use LivewireAlert;

    public $agencyId;
    public $agency;
    public $user;
    public $modalId = 'agency-modal-form';
    public $selectedType, $name, $contactNumber, 
            $website, $street, $latitude, $longitude;
    public $provinceId, $cityId, $barangayId;

    protected function rules()
    {
        return [
            'selectedType' => ['bail', 'required'],
            'name' => ['bail', 'required'],
            'contactNumber' => ['bail', 'required', 'numeric'],
            'website' => ['bail', 'nullable'],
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

    public function mount($agencyId = null)
    {
        $this->agencyId = $agencyId;
        $this->agency = Agency::find($agencyId);
        $this->user = Auth::user();

        if ($this->agencyId) {
            $this->selectedType = $this->agency->type;
            $this->name = $this->agency->name;
            $this->contactNumber = $this->agency->contact_number;
            $this->website = $this->agency->website;
            $this->street = $this->agency->street;
            $this->provinceId = $this->agency->province_id;
            $this->cityId = $this->agency->city_id;
            $this->barangayId = $this->agency->barangay_id;
            $this->latitude = $this->agency->latitude;
            $this->longitude = $this->agency->longitude;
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

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function save()
    {
        $this->validate();
        $user = $this->user;

        $statusMessage = $this->agencyId
            ? 'The agency was updated.'
            : 'The agency was created.';

        Agency::updateOrCreate(['id' => $this->agencyId], [
            'type' => $this->selectedType,
            'name' => $this->name,
            'contact_number' => $this->contactNumber,
            'website' => $this->website,
            'street' => $this->street,
            'province_id' => $user->province_id != null ? $user->province_id : $this->provinceId,
            'city_id' => $user->city_id != null ? $user->city_id : $this->cityId,
            'barangay_id' => $user->barangay_id != null ? $user->barangay_id : $this->barangayId,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude
        ]);

        $this->dispatch('refreshDatatable')->to(AgencyDatatable::class);
        $this->dispatch('refresh')->to(AgencyDetails::class);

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
        $types = AgencyType::getValues();

        return view('livewire.agency.agency-form-modal', compact('types'));
    }
}
