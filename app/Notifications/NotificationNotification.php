<?php

namespace App\Notifications;

use App\Models\Notification as NotificationModel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use NotificationChannels\Telegram\TelegramMessage;

class NotificationNotification extends Notification
{
  use Queueable;

  private NotificationModel $notification;

  /**
   * Create a new notification instance.
   */
  public function __construct(NotificationModel $notification)
  {
    $this->notification = $notification;
  }

  /**
   * Get the notification's delivery channels.
   *
   * @return array<int, string>
   */
  public function via(object $notifiable): array
  {
    return ['telegram'];
  }

  public function toTelegram(object $notifiable): \NotificationChannels\Telegram\TelegramBase
  {
    $notificationMessage = Str::upper($this->notification->title) . ': ' . $this->notification->message;
    return TelegramMessage::create()
      ->line($notificationMessage);
  }

  /**
   * Get the array representation of the notification.
   *
   * @return array<string, mixed>
   */
  public function toArray(object $notifiable): array
  {
    return [
      //
    ];
  }
}
