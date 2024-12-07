<?php

namespace App\Livewire\Advisory;

use App\Models\Advisory;
use App\Models\File;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class AdvisoryDetails extends Component
{
    use LivewireAlert;

    public $advisory;
    public $isVisible;

    protected function rules()
    {
        return ['isVisible' => ['bail', 'boolean']];
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'checkVisibility',
            'uncheckVisibility',
            'deleteImage'
        ];
    }

    public function mount($advisoryId)
    {
        $this->advisory = Advisory::find($advisoryId);
        $this->isVisible = $this->advisory->is_visible;
    }

    public function uncheck(Advisory $advisory)
    {
      $this->alert('warning', 'Turn Off Visibility', [
        'position' => 'center',
        'timer' => '',
        'toast' => false,
        'text' => 'Are you sure you want to do this?',
        'showConfirmButton' => true,
        'onConfirmed' => 'uncheckVisibility',
        'confirmButtonText' => 'CONFIRM',
        'cancelButtonText' => 'CANCEL',
        'reverseButtons' => true,
        'showCancelButton' => true,
        'onDismissed' => '',
        'data' => ['advisory' => $advisory->id]
      ]);
    }
  
    public function uncheckVisibility($data)
    {
        if ($advisory = Advisory::find(Arr::get($data, 'advisory'))) {
            $advisory->is_visible = false;
            $advisory->save();

            $this->dispatch('refresh');
            return $this->alert('success', 'Advisory visibility has been turned off.', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            ]);
        }
    }

    public function check(Advisory $advisory)
    {
        $this->alert('warning', 'Turn On Visibility', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'checkVisibility',
            'confirmButtonText' => 'CONFIRM',
            'cancelButtonText' => 'CANCEL',
            'reverseButtons' => true,
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['advisory' => $advisory->id]
        ]);
    }
  
    public function checkVisibility($data)
    {
      if ($advisory = Advisory::find(Arr::get($data, 'advisory'))) {
            $advisory->is_visible = true;
            $advisory->save();
    
            $this->dispatch('refresh');
            return $this->alert('success', 'Advisory visibility has been turned on.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function delete(File $file)
    {
        $this->alert('warning', 'Delete Advisory Image', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteImage',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['file' => $file->id]
        ]);
    }

    public function deleteImage($data)
    {
        if ($file = File::find(Arr::get($data, 'file'))) {
            $file->delete();

            return $this->alert('success', 'The advisory image was successfully deleted.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function render()
    {
        $files = File::where('file_id', $this->advisory->id)
            ->where('file_type', Advisory::class)
                ->get();

        return view('livewire.advisory.advisory-details', 
            compact('files'));
    }
}
