<?php

namespace App\Livewire\User;

use App\Livewire\User\UserList;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use Spatie\Permission\Models\Role;

class AttachRole extends ModalComponent
{
  use LivewireAlert;

  public User $user;
  public $selectedItems = [];

  protected function getAvailableRoles()
  {
    $roles = Role::select('id', 'name')
      ->whereNotIn('id', $this->user->roles()->pluck('id'))
      ->get();

    return $roles;
  }

  public function save()
  {
    $this->user->roles()->attach($this->selectedItems);
    $this->closeModal();
    $this->dispatch('refresh')->to(UserList::class);
    $this->alert('success', 'Roles attached successfully', [
      'position' => 'center',
      'timer' => 3000,
      'toast' => false,
      'showConfirmButton' => false,
    ]);
  }

  public function mount($userId)
  {
    $this->user = User::find($userId);
  }

  public function render()
  {
    $availableRoles = $this->getAvailableRoles();
    return view('livewire.user.attach-role', compact('availableRoles'));
  }
}
