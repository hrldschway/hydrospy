<?php

namespace App\Livewire\Notification;

use App\Models\Notification;
use Livewire\Component;

class Show extends Component
{
  public $notification;

  public function mount($notificationId)
  {
    $this->notification = Notification::find($notificationId);
  }

  public function render()
  {
    return view('livewire.notification.show');
  }
}
