<?php

namespace App\Notifications;

use App\Models\Advisory;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class AdvisoryNotification extends Notification
{
  use Queueable;

  public $advisory;

  /**
   * Create a new notification instance.
   */
  public function __construct(Advisory $advisory)
  {
    $this->advisory = $advisory;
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
    $url = route('advisories.show', $this->advisory->id);

    return TelegramMessage::create()
      ->line("You've got a new advisory titled: *" . $this->advisory->title . '*.')
      ->button('View Advisory', $url);
  }

  /**
   * Get the array representation of the notification.
   *
   * @return array<string, mixed>
   */
  public function toArray(object $notifiable): array
  {
    return [];
  }
}
