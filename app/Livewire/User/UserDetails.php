<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UserDetails extends Component
{
    use LivewireAlert;

    public $user;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile'
        ];
    }

    public function mount($userId)
    {
        $this->user = User::find($userId);
    }

    public function confirmDeleteFile(User $user)
    {
        $this->alert('warning', 'Remove Profile Photo', [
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
            'data' => ['userId' => $user->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($user = User::find(Arr::get($data, 'userId'))) {
            $user->profile_photo_path = null;
            if ($user->file) {
                $user->file->delete();
            }
            $user->save();

            $this->dispatch('refresh')->to(UserDetails::class);

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The profile photo has been removed.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.user.user-details');
    }
}
