<?php

namespace App\Livewire\SensorGroup;

use App\Models\SensorGroup;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SensorGroupFormModal extends ModalComponent
{
    use LivewireAlert;

    public $sensorGroupId;
    public $name;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'selectedProvinceChanged' => 'getSelectedProvince',
            'selectedCityChanged' => 'getSelectedCity',
            'selectedBarangayChanged' => 'getSelectedBarangay'
        ];
    }

    protected function rules()
    {
        return [
            'name' => ['bail', 'required']
        ];
    }

    public function save()
    {
        $this->validate();
        $user = Auth::user();

        $statusMessage = $this->sensorGroupId
        ? 'The sensor group was updated.'
        : 'The sensor group was created.';

        SensorGroup::updateOrCreate(['id' => $this->sensorGroupId], [
            'name' => $this->name,
            'province_id' => $user->province_id != null ? $user->province_id : null,
            'city_id' => $user->city_id != null ? $user->city_id : null,
            'barangay_id' => $user->barangay_id != null ? $user->barangay_id : null
        ]);

        $this->dispatch('refreshDatatable')->to(SensorGroupDatatable::class);
        $this->dispatch('refresh')->to(SensorGroupDetails::class);

        $this->closeModal();
        $this->alert('success', '', 
            [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $statusMessage,
            ]
        );
    }

    public function mount($sensorGroupId = null)
    {
        $this->sensorGroupId = $sensorGroupId;
        if ($sensorGroup = SensorGroup::find($this->sensorGroupId)) {
            $this->name = $sensorGroup->name;
        }
    }

    public function render()
    {
        return view('livewire.sensor-group.sensor-group-form-modal');
    }
}
