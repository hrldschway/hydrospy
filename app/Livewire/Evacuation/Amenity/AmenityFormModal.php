<?php

namespace App\Livewire\Evacuation\Amenity;

use App\Livewire\Evacuation\EvacuationDetails;
use App\Models\Amenity;
use App\Models\Evacuation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AmenityFormModal extends ModalComponent
{
    use LivewireAlert;

    public $evacuation;
    public $amenity;
    public $name;
  
    protected function rules()
    {
        return [
            'name' => ['bail', 'required']
        ];
    }
  
    public function mount($evacuationId, $amenityId = null)
    {
        $this->evacuation = Evacuation::find($evacuationId);
        $this->amenity = Amenity::findOrNew($amenityId);
        if ($this->amenity->id) {
            $this->name = $this->amenity->name;
        }
    }
  
    public function save()
    {
        $this->validate();
        
        $this->amenity->id ? 
            'Report type was successfully updated.' :
            'Report type was successfully created.';

        $this->amenity->evacuation_id = $this->evacuation->id;
        $this->amenity->name = $this->name;
        $this->amenity->save();
    
        $this->dispatch('refresh')->to(EvacuationDetails::class);
    
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The incident report was successfully rejected.',
        ]);
    }

    public function render()
    {
        return view('livewire.evacuation.amenity.amenity-form-modal');
    }
}
