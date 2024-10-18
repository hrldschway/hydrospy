<?php

namespace App\Livewire\Agency;

use App\Enums\AgencyType;
use App\Models\Agency;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AgencyFormModal extends ModalComponent
{
    use LivewireAlert;

    public $agencyId;
    public $agency;
    public $selectedType, $name, $street;

    protected function rules()
    {
        return [
            'selectedType' => ['bail', 'required'],
            'name' => ['bail', 'required'],
            'street' => ['bail', 'required'],
        ];
    }

    public function mount($agencyId = null)
    {
        $this->agencyId = $agencyId;
        $this->agency = Agency::find($agencyId);

        if ($this->agencyId) {
            $this->selectedType = $this->agency->type;
            $this->name = $this->agency->name;
            $this->street = $this->agency->street;
        }
    }

    public function save()
    {
        $this->validate();
        $user = Auth::user();

    $statusMessage = $this->agencyId
      ? 'The agency was updated.'
      : 'The agency was created.';

        Agency::updateOrCreate(['id' => $this->agencyId], [
            'type' => $this->selectedType,
            'name' => $this->name,
            'street' => $this->street,
            'province_id' => $user->province_id != null ? $user->province_id : null,
            'city_id' => $user->city_id != null ? $user->city_id : null,
            'barangay_id' => $user->barangay_id != null ? $user->barangay_id : null
        ]);

        $this->dispatch('refreshDatatable')->to(AgencyDatatable::class);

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

    public function render()
    {
        $types = AgencyType::getValues();

        return view('livewire.agency.agency-form-modal', compact('types'));
    }
}
