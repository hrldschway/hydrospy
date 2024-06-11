<?php

namespace App\Livewire\User\Columns;

use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Actions extends Component
{
    use LivewireAlert;

    public $user;

    protected function getListeners()
    {
        return [
            'deleteUser'
        ];
    }

    public function mount($userId)
    {
        $this->user = User::find($userId);
    }

    public function delete(User $user)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete User',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteUser',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['user' => $user->id]
        ]);
    }

    public function deleteUser($data)
    {
        if ($user = User::find(Arr::get($data, 'user'))) {
            $user->delete();

            $this->dispatch('user-saved');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The user has been deleted.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.user.columns.actions');
    }
}
