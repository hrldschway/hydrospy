<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Console\Command;

class GetTelegramUpdates extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'telegram:get-updates';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Get telegram updates with telegram webhook.';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $telegramService = app(TelegramService::class);
    $updateId = 0;
    $updates = $telegramService->getUpdated($updateId);
    foreach ($updates as $update) {
      $this->handleStartCommand($update);
      $updateId = $update['update_id'];
    }
    $updates = $telegramService->getUpdated($updateId + 1);
    return Command::SUCCESS;
  }

  protected function handleStartCommand(array $update)
  {
    $telegramService = app(TelegramService::class);
    $chatId = $update['message']['chat']['id'];
    $text = $update['message']['text'];

    if (!preg_match('/start (.*)/', $text, $matches)) {
      $this->error('No valid telegram token found.');
      return;
    }

    $token = $matches[1];
    $user = User::where('telegram_token', $token)->first();

    if (!$user) {
      $this->error('No user exists with this telegram token.');
      return;
    }

    if ($user->telegram_id) {
      $telegramService->sendMessage($chatId, 'The user already has a bound Telegram account.');
    } else {
      $user->telegram_id = $chatId;
      $user->save();

      $telegramService->sendMessage($chatId, 'Your Telegram account is now associated with your HydroSpy account.');
    }
  }
}
