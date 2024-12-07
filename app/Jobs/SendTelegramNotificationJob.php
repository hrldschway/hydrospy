<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Services\TelegramService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class SendTelegramNotificationJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public $notification;

  /**
   * Create a new job instance.
   */
  public function __construct(Notification $notification)
  {
    $this->notification = $notification;
  }

  /**
   * Execute the job.
   */
  public function handle(): void
  {
    $telegramService = app(TelegramService::class);

    $telegramIds = $this->notification->users()
      ->select('telegram_id')
      ->whereNotNull('telegram_id')
      ->pluck('telegram_id');

    if ($telegramIds->isEmpty()) {
      throw new Exception('No specified telegram IDs to send notification to.');
    }

    try {
      $notificationMessage = Str::upper($this->notification->title) . ': ' . $this->notification->message;
      foreach ($telegramIds as $telegramId) {
        $telegramService->sendMessage(
          $telegramId,
          $notificationMessage
        );
      }
    } catch (\Exception $e) {
      throw ($e);
    }
  }
}
