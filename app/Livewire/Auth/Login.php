<?php

namespace App\Livewire\Auth;

use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Livewire\Component;

class Login extends Component
{
  public $dashboardRoute, $loginRoute;
  public $email, $password;

  protected function rules()
  {
    return [
      'email' => ['bail', 'required', 'string', 'email', 'exists:users,email'],
      'password' => ['bail', 'required', 'string']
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
