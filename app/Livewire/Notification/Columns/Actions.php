<?php

namespace App\Livewire\Notification\Columns;

use App\Models\Notification;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Actions extends Component
{
  use LivewireAlert;

  public $notification;

  protected function getListeners()
  {
    return [
      'deleteNotification'
    ];
  }

  public function mount($notificationId)
  {
    $this->notification = Notification::find($notificationId);
  }

  public function delete(Notification $notification)
  {
    $this->alert('warning', '', [
      'position' => 'center',
      'timer' => null,
      'toast' => false,
      'title' => 'Delete Notification' . ' ' . $notification->title,
      'text' => 'Are you sure you want to do this?',
      'showConfirmButton' => true,
      'onConfirmed' => 'deleteNotification',
      'showCancelButton' => true,
      'onDismissed' => '',
      'confirmButtonText' => 'Delete',
      'reverseButtons' => true,
      'data' => ['notification' => $notification->id]
    ]);
  }

  public function render()
  {
    return view('livewire.notification.columns.actions');
  }
}
