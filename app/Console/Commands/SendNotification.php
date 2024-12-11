<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\User;
use App\Notifications\NotificationNotification;
use App\Traits\SendNotification as TraitsSendNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification as FacadesNotification;
use Exception;
use Illuminate\Support\Carbon;

class SendNotification extends Command
{
  use TraitsSendNotification;

  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'notification:send';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Send scheduled notifications.';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    try {
      $this->info('Fetching scheduled notifications...');
      $scheduledNotifications = Notification::whereNotNull('schedule_at')
        ->whereDate('schedule_at', '<=', Carbon::now())
        ->where('is_sent', false)->limit(5)->get();
      if ($scheduledNotifications->isEmpty()) {
        $this->info('No scheduled notification found.');
        return;
      }
      $this->withProgressBar($scheduledNotifications, function (Notification $notification) {
        $this->sendNotification($notification);
        $users = User::select('id', 'telegram_id')->whereIn('id', $this->getUserIds($notification))->get();
        FacadesNotification::send($users, new NotificationNotification($notification));

        $notification->is_sent = true;
        $notification->save();
      });
      $this->newLine();
      $this->info('Notifications has been sent.');
    } catch (Exception $e) {
      throw ($e);
    }
  }
}
