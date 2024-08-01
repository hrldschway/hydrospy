<?php

namespace App\Livewire\Notification;

use App\Models\ExpoPushToken;
use App\Models\Notification;
use Exception;
use ExpoSDK\Expo;
use ExpoSDK\ExpoMessage;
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

  public function sendNotification()
  {
    try {
      $notification = $this->notification;

      $messages = [
        (new ExpoMessage([
          'title' => $notification->title,
          'body' => $notification->message,
          'data' => collect($notification->data)
        ]))
      ];

      $expoTokens = ExpoPushToken::select('token')
        ->where(
          'user_id',
          $notification->users()->select('user_id')
            ->pluck('user_id')
        )->pluck('token');

      $response = (new Expo)->send($messages)->to($expoTokens);

      if ($response->getStatusCode() === 200) {
        $this->alert('success', 'Notification Sent', [
          'position' => 'center',
          'timer' => 3000,
          'toast' => false,
          'text' => 'Users will see the notifications in their phones.',
        ]);
      }

      throw new Exception('FCM V1 service account key is not configured.');
    } catch (\Throwable $th) {
      throw ($th);
    }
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
