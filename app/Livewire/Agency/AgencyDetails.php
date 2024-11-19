<?php

namespace App\Livewire\Agency;

use App\Models\Agency;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class AgencyDetails extends Component
{
    use LivewireAlert;

    public $agency;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile'
        ];
    }

    public function mount($agencyId)
    {
        $this->agency = Agency::find($agencyId);
    }

    public function confirmDeleteFile(Agency $agency)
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
            'data' => ['agencyId' => $agency->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($agency = Agency::find(Arr::get($data, 'agencyId'))) {
            $agency->photo_url = null;
            if ($agency->file) {
                $agency->file->delete();
            }
            $agency->save();

            $this->dispatch('refresh');

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The agency photo has been removed.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.agency.agency-details');
    }
}
