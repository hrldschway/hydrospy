<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendTelegramNotification extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'telegram:send-notification {notification}';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Command description';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $notification = Notification::find($this->argument('notification'));

    $telegramService = app(TelegramService::class);

    $telegramIds = $notification->users()
      ->select('telegram_id')->pluck('telegram_id');

    $this->withProgressBar($telegramIds, function (string $telegramId) use ($notification, $telegramService) {
      $telegramService->sendMessage(
        $telegramId,
        $notification->message
      );
    });
  }
}
