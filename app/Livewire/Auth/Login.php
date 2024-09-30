<?php

namespace App\Livewire\Auth;
use Livewire\Component;

class Login extends Component
{
  public $dashboardRoute, $loginRoute;
  public $email, $password, $remember = false;

  protected function rules()
  {
    return [
      'email' => ['bail', 'required', 'string', 'email', 'exists:users,email'],
      'password' => ['bail', 'required', 'string'],
      'remember' => ['bail', 'boolean']
    ];
  }

  public function login()
  {
    $validated = $this->validate();
    $this->dispatch('login-user', data: $validated);
  }

  public function mount()
  {
    $this->dashboardRoute = route('dashboard');
    $this->loginRoute = route('login');
  }

  public function render()
  {
    return view('livewire.auth.login');
  }
}
