<?php

namespace App\Livewire\Notification;

use App\Models\Notification;
use Livewire\Component;

class NotificationDetails extends Component
{
  public $notification;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh'
    ];
  }

  public function mount($notificationId)
  {
    $this->notification = Notification::find($notificationId);
  }

  public function render()
  {
    return view('livewire.notification.notification-details');
  }
}
