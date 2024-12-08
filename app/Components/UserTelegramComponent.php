<?php

namespace App\Components;

use App\Models\User;
use App\Traits\LinkTelegram;
use Illuminate\Support\Arr;
use Spatie\LivewireWizard\Components\StepComponent;

class UserTelegramComponent extends StepComponent
{
  use LinkTelegram;

  public $telegramLink;

  public function stepInfo(): array
  {
    return [
      'label' => 'Subscribe To Telegram',
    ];
  }

  public function mount()
  {
    $userEmail = Arr::get($this->state()->forStep('user-info-step'), 'email');
    if ($user = User::where('email', $userEmail)->first()) {
      $this->telegramLink = $this->createTelegramDeepLink($user);
    }
  }

  public function render()
  {
    return view('components.register-user-wizard.steps.user-telegram');
  }
}
