<?php

namespace App\Livewire\Evacuation;

use App\Models\Evacuation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class EvacuationFormModal extends ModalComponent
{
    use LivewireAlert;

    public $evacuationId;
    public $evacuation;
    public $name, $street, $latitude, $longitude;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required', Rule::unique('evacuations', 'name')
                ->ignore($this->evacuationId ?? null)],
            'street' => ['bail', 'required'],
            'latitude' => ['bail', 'required', 'numeric', 'between:-90,90'],
            'longitude' => ['bail', 'required', 'numeric', 'between:-180,180']
        ];
    }

    public function mount($evacuationId = null)
    {
        $this->evacuationId = $evacuationId;
        $this->evacuation = Evacuation::find($evacuationId);

        if ($this->evacuationId) {
            $this->name = $this->evacuation->name;
            $this->street = $this->evacuation->street;
            $this->latitude = $this->evacuation->latitude;
            $this->longitude = $this->evacuation->longitude;
        }
    }

    public function save()
    {
        $this->validate();
        $user = Auth::user();

        $statusMessage = $this->evacuationId
        ? 'The evacuation was updated.'
        : 'The evacuation was created.';

        Evacuation::updateOrCreate(['id' => $this->evacuationId], [
            'name' => $this->name,
            'street' => $this->street,
            'province_id' => $user->province_id != null ? $user->province_id : null,
            'city_id' => $user->city_id != null ? $user->city_id : null,
            'barangay_id' => $user->barangay_id != null ? $user->barangay_id : null,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ]);

        $this->dispatch('refreshDatatable')->to(EvacuationDatatable::class);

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
        return view('livewire.evacuation.evacuation-form-modal');
    }
}
