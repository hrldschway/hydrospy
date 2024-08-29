<?php

namespace App\Livewire\Notification;

use App\Models\Notification;
use Illuminate\Support\Str;
use Livewire\Component;

class Notificationable extends Component
{
  public $modelClass, $label, $isPolymorphic;

  public $notification;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh'
    ];
  }

  protected function getHasRelatedModel()
  {
    return $this->notification->{Str::lower(Str::plural(class_basename($this->modelClass)))}()->exists();
  }

  protected function getPaginatedNotificationables()
  {
    $notificationables = $this->notification->{Str::lower(Str::plural(class_basename($this->modelClass)))}();

    return $notificationables->paginate();
  }

  public function mount($notificationId, string $modelClass, string $label)
  {
    $this->notification = Notification::find($notificationId);
    $this->modelClass = $modelClass;
    $this->label = $label;
  }

  public function render()
  {
    $hasRelatedModel = $this->getHasRelatedModel();
    $notificationables = $this->getPaginatedNotificationables();
    return view('livewire.notification.notificationable', compact('hasRelatedModel', 'notificationables'));
  }
}
