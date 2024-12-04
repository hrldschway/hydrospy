<?php

return [
  'bots' => [
    env('TELEGRAM_BOT_NAME') => [
      'token'       => env('TELEGRAM_BOT_TOKEN'),
    ],
    'default' => env('TELEGRAM_BOT_NAME')
  ]
];
