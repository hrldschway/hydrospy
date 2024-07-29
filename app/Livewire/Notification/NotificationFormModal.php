<?php

namespace App\Livewire\Notification;

use App\Models\Notification;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class NotificationFormModal extends ModalComponent
{
  use LivewireAlert;

  public $notificationId;
  public $title, $message;

  protected function rules()
  {
    return [
      'title' => ['bail', 'required'],
      'message' => ['bail', 'required']
    ];
  }

  public function save()
  {
    $validated = $this->validate();

    $statusMessage = $this->notificationId
      ? 'The notification was created.'
      : 'The notifiication was updated.';

    $notification = Notification::updateOrCreate(['id' => $this->notificationId], [
      'title' => $this->title,
      'message' => $this->message,
      'url' => ''
    ]);

    $notification->data = json_encode([
      'id' => $notification->id,
      'url' => 'notifications/1'
    ]);
    $notification->save();

    $this->closeModal();
    $this->alert(
      'success',
      '',
      [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => $statusMessage,
      ]
    );
  }

  public function render()
  {
    return view('livewire.notification.notification-form-modal');
  }
}
