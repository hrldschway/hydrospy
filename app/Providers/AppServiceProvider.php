<?php

namespace App\Providers;

use App\Core\KTBootstrap;
use App\Components\RegisterWizardComponent;
use App\Components\UserAddressComponent;
use App\Components\UserInfoComponent;
use App\Components\UserTelegramComponent;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    //
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    // Update defaultStringLength
    Builder::defaultStringLength(191);

    KTBootstrap::init();

    Livewire::component('register-user-wizard', RegisterWizardComponent::class);
    Livewire::component('user-info-step', UserInfoComponent::class);
    Livewire::component('user-address-step', UserAddressComponent::class);
    Livewire::component('user-telegram-step', UserTelegramComponent::class);
  }
}
