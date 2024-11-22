<?php

namespace App\Traits;

use App\Models\ExpoPushToken;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use ExpoSDK\Expo;
use ExpoSDK\ExpoMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait SendNotification
{
  public function sendNotification(Notification $notification)
  {
    try {
      $messages = array_map(function ($data) use ($notification) {
        return new ExpoMessage([
          'title' => $notification->title,
          'body' => $notification->message,
          'data' => collect($data)
        ]);
      }, [$notification->data]);

      $expoTokens = ExpoPushToken::select('token')
        ->whereIn('user_id', $this->getExpoTokens($notification))
        ->pluck('token');

      $notification->is_sent = true;
      $notification->schedule_at = Carbon::now();
      $notification->save();

      $response = 'No users to send notification to.';
      if ($expoTokens->isNotEmpty()) {
        $response = (new Expo())->send($messages)->to($expoTokens->toArray())->push();
      }
      return $response;
    } catch (Exception $e) {
      throw new Exception('FCM V1 service account key is not configured: ' . $e->getMessage());
    }
  }

  private function getExpoTokens(Notification $notification)
  {
    $notificationableTypes = DB::table('notificationables')
      ->where('notification_id', $notification->id)
      ->where('notificationable_type', '!=', User::class)
      ->pluck('notificationable_type');

    $userIds = collect();

    foreach ($notificationableTypes as $notificationableType) {
      $notificationRelationship = Str::plural(Str::lower(class_basename($notificationableType)));

      $notificationableIds = $notification->{$notificationRelationship}()->select('notificationable_id')->pluck('notificationable_id');

      $relatedTableName = Str::lower(class_basename($notificationableType));
      $relatedTable = collect([$relatedTableName, 'user'])->sort()->implode('_');

      $relatedUserIds = DB::table($relatedTable)
        ->select('user_id')
        ->whereIn($relatedTableName . '_id', $notificationableIds)
        ->pluck('user_id');

      $userIds = $userIds->merge($relatedUserIds);
    }

    return $userIds->merge($notification->users()->pluck('user_id'));
  }
}
