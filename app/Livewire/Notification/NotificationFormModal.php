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
      ? 'The notifiication was updated.'
      : 'The notification was created.';

    $notification = Notification::updateOrCreate(['id' => $this->notificationId], [
      'title' => $this->title,
      'message' => $this->message,
      'url' => ''
    ]);

    $notification->data = json_encode([
      'id' => $notification->id,
      'url' => 'notifications/' . $notification->id
    ]);
    $notification->save();

    $this->dispatch('refreshDatatable')->to(NotificationDatatable::class);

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

  public function mount($notificationId = null)
  {
    $this->notificationId = $notificationId;
    if ($notification = Notification::find($this->notificationId)) {
      $this->title = $notification->title;
      $this->message = $notification->message;
    }
  }

  public function render()
  {
    return view('livewire.notification.notification-form-modal');
  }
}
