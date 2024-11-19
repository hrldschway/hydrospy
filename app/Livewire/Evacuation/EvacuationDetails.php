<?php

namespace App\Livewire\Evacuation;

use App\Models\Amenity;
use App\Models\Evacuation;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class EvacuationDetails extends Component
{
    use LivewireAlert;

    public $evacuation;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile',
            'deleteAmenity'
        ];
    }

    public function mount($evacuationId)
    {
        $this->evacuation = Evacuation::find($evacuationId);
    }

    public function confirmDeleteFile(Evacuation $evacuation)
    {
        $this->alert('warning', 'Remove Agency Photo', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteFile',
            'onDismissed' => '',
            'data' => ['evacuationId' => $evacuation->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($evacuation = Evacuation::find(Arr::get($data, 'evacuationId'))) {
            $evacuation->photo_url = null;
            if ($evacuation->file) {
                $evacuation->file->delete();
            }
            $evacuation->save();

            $this->dispatch('refresh');

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The evacuation photo has been removed.',
            ]);
        }
    }

    public function delete(Amenity $amenity)
    {
        $this->alert('warning', 'Delete Amenity', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAmenity',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['amenity' => $amenity->id]
        ]);
    }
  
    public function deleteAmenity($data)
    {
        if ($amenity = Amenity::find(Arr::get($data, 'amenity'))) {
            $amenity->delete();
    
            return $this->alert('success', 'Amenity was successfully deleted.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function render()
    {
        $amenities = Amenity::where('evacuation_id', $this->evacuation->id)
            ->orderBy('name')->paginate();

        return view('livewire.evacuation.evacuation-details', 
            compact('amenities'));
    }
}
