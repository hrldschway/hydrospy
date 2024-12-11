<?php

namespace App\Components;

use Illuminate\Validation\Rules\Password;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Spatie\LivewireWizard\Components\StepComponent;

class UserInfoComponent extends StepComponent
{
  use LivewireAlert;

  public $name, $email, $password;

  protected function rules()
  {
    return [
      'name' => ['bail', 'required', 'string'],
      'email' => ['bail', 'required', 'string', 'email'],
      'password' => ['bail', 'required', Password::min(8)],
    ];
  }

  public function register()
  {
    $this->validate();
    $this->nextStep();
  }

  public function stepInfo(): array
  {
    return [
      'label' => 'Register',
      'icon' => 'fa-shopping-cart'
    ];
  }

  public function render()
  {
    return view('components.register-user-wizard.steps.user-info');
  }
}
