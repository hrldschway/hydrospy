<?php

namespace App\Traits;

use App\Models\User;
use Exception;
use Illuminate\Support\Str;

trait LinkTelegram
{
  public function generateTelegramToken(User $user)
  {
    $token = Str::random(32);
    $tokenExists = User::where('telegram_token', $token)->exists();

    while ($tokenExists) {
      $token = Str::random(32);
      $tokenExists = User::where('telegram_token', $token)->exists();
    }

    $user->telegram_token = $token;
    $user->save();

    return $token;
  }

  public function createTelegramDeepLink(User $user)
  {
    if (!env('TELEGRAM_BOT_NAME')) {
      throw new Exception('Setup your telegram bot account.');
    }
    $token = $this->generateTelegramToken($user);
    return 'https://t.me/' . env('TELEGRAM_BOT_NAME') . '?start=' . $token;
  }
}
