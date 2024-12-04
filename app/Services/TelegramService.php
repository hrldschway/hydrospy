<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class TelegramService
{
  private $token;

  public function __construct()
  {
    $this->token = env('TELEGRAM_BOT_TOKEN');
    if (!$this->token) {
      throw new Exception('Set your telegram bot token in environment.');
    }
  }

  protected function execute($method, $params = [])
  {
    $url = sprintf('https://api.telegram.org/bot%s/%s', $this->token, $method);
    $request = Http::post($url, $params);
    return $request->json('result', []);
  }

  public function getUpdated(int $offset)
  {
    $response = $this->execute('getUpdates', [
      'offset' => $offset
    ]);
    return $response;
  }

  public function sendMessage(string $chatId, string $text)
  {
    $response = $this->execute('sendMessage', [
      'chat_id' => $chatId,
      'text' => $text,
    ]);
    return $response;
  }
}
