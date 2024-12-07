<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationCollection;
use App\Jobs\SendTelegramNotificationJob;
use App\Models\ExpoPushToken;
use App\Models\Notification;
use ExpoSDK\Expo;
use ExpoSDK\ExpoMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Closure;
use Exception;
use Throwable;

class NotificationController extends Controller
{
  public function storeExpoPushToken(Request $request)
  {
    try {
      $validator = Validator::make(
        $request->all(),
        [
          'token' => [
            'bail',
            'required',
            'string',
            'regex:/^ExponentPushToken\[([a-zA-Z0-9\S]{22})]$/',
            function (string $attribute, mixed $value, Closure $fail) use ($request) {
              if ($hasExistingRecord = ExpoPushToken::where('user_id', object_get($request->user(), 'id'))
                ->where('token', $value)->exists()
              ) {
                $fail('The expo push token is already being used by this user.');
              }
            }
          ]
        ],
        [
          'token.regex' => 'Please use a valid expo push token.'
        ]
      );

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      $expoPushToken = new ExpoPushToken([
        'user_id' => object_get($request->user(), 'id'),
        'token' => $request->token
      ]);
      $expoPushToken->save();

      return response()->json([
        'message' => 'Expo push token is created.'
      ]);
    } catch (Throwable $th) {
      return response()->json([
        'message' => $th
      ], 500);
    }
  }

  public function sendPushNotification(Notification $notification, Request $request)
  {
    try {
      $messages = [
        (new ExpoMessage([
          'title' => $notification->title,
          'body' => $notification->message,
          'data' => collect($notification->data)
        ]))
      ];

      $to = [
        'ExponentPushToken[jCr3U0JnfW65xsVoglr7IO]',
        // 'ExponentPushToken[rH3tiLMp2NcSp9KvHypyl6]'
      ];

      $response = (new Expo)->send($messages)->to($to)->push();

      if ($response->getStatusCode() === 200) {
        return response()->json([
          'message' => 'Sent push notification!'
        ]);
      }

      throw new Exception('FCM V1 service account key is not configured.');
    } catch (\Throwable $th) {
      return response()->json(['message' => 'Something went wrong.', 'error' => $th], 500);
    }
  }

  public function index(Request $request)
  {
    $notifications = Notification::select('notifications.*')
      ->join('notification_user', 'notifications.id', 'notification_user.notification_id')
      ->join('users', 'users.id', 'notification_user.user_id')
      ->where('users.id', object_get($request->user(), 'id'))
      ->where('notifications.is_sent', true);

    $notifications = $notifications->paginate();

    return response()->json(new NotificationCollection($notifications));
  }

  public function sendTelegramNotification(Notification $notification, Request $request)
  {
    SendTelegramNotificationJob::dispatch($notification);

    return response()->json([
      'message' => 'Your notification has been sent.'
    ]);
  }
}
