<?php

namespace App\Jobs;

use App\Models\Advisory;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\AdvisoryNotification;
use App\Notifications\NotificationNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification as FacadesNotification;
use Exception;

class SendTelegramMessage implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public Model $model;

  /**
   * Create a new job instance.
   */
  public function __construct(Model $model)
  {
    $this->model = $model;
  }

  protected function sendTelegramNotification()
  {
    switch (get_class($this->model)) {
      case Advisory::class:
        $users = User::select('id', 'telegram_id')->whereNotNull('telegram_id')->get();
        FacadesNotification::send($users, new AdvisoryNotification($this->model));
        break;
      case Notification::class:
        $users = $this->model->users()
          ->select('users.id', 'telegram_id')
          ->whereNotNull('telegram_id')
          ->get();
        FacadesNotification::send($users, new NotificationNotification($this->model));
        break;
    }
  }

  /**
   * Execute the job.
   */
  public function handle(): void
  {
    try {
      $this->sendTelegramNotification();
    } catch (Exception $e) {
      throw ($e);
    }
  }
}
