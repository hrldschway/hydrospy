<?php

namespace App\Components;

use Spatie\LivewireWizard\Components\WizardComponent;

class RegisterWizardComponent extends WizardComponent
{
  public function steps(): array
  {
    return [
      UserInfoComponent::class,
      UserAddressComponent::class,
      UserTelegramComponent::class
    ];
  }
}
