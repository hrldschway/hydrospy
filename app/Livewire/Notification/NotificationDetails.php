<?php

namespace App\Livewire\Notification;

use App\Jobs\SendTelegramNotificationJob;
use App\Models\ExpoPushToken;
use App\Models\Notification;
use Carbon\Carbon;
use Exception;
use ExpoSDK\Expo;
use ExpoSDK\ExpoMessage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class NotificationDetails extends Component
{
  use LivewireAlert;

  public $notification;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh'
    ];
  }

  public function sendNotification()
  {
    if ($this->notification->is_sent) {
      $this->alert('error', 'Notification Already Sent', [
        'position' => 'center',
        'timer' => '1500',
        'toast' => false,
        'text' => 'You cannot resend notification.',
      ]);
      return;
    }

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
        ->whereIn(
          'user_id',
          $notification->users()->select('user_id')
            ->pluck('user_id')
        )->pluck('token');

      if ($expoTokens->isNotEmpty()) {
        $response = (new Expo)->send($messages)->to($expoTokens->toArray())->push();

        if ($response->getStatusCode() === 200) {
          $notification->is_sent = true;
          $notification->schedule_at = Carbon::now();
          $notification->save();

          $this->alert('success', 'Notification Sent', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Users will see the notifications in their phones.',
          ]);
        }
        return;
      } else {
        SendTelegramNotificationJob::dispatch($notification);
        $notification->is_sent = true;
        $notification->schedule_at = Carbon::now();
        $notification->save();

        $this->alert('warning', 'No Notification Sent', [
          'position' => 'center',
          'timer' => 3000,
          'toast' => false,
          'text' => 'No users are using the mobile app to sent notification to.',
        ]);
        return;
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
