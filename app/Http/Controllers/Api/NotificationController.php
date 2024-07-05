<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExpoPushToken;
use ExpoSDK\Expo;
use ExpoSDK\ExpoMessage;
use Illuminate\Http\Request;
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
            'bail', 'required', 'string', 'regex:/^ExponentPushToken\[([a-zA-Z0-9]{22})]$/',
            function (string $attribute, mixed $value, Closure $fail) use ($request) {
              if ($hasExistingRecord = ExpoPushToken::where('user_id', object_get($request->user(), 'id'))->exists()) {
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

  public function sendPushNotification(Request $request)
  {
    try {
      $messages = [
        (new ExpoMessage([
          'title' => 'You Got A Notification',
          'body' => 'Here\'s the notification message.',
          'data' => ['url' => 'sensors/1',]
        ]))
      ];

      $to = [
        'ExponentPushToken[jCr3U0JnfW65xsVoglr7IO]',
      ];

      $response = (new Expo)->send($messages)->to($to)->push();

      if ($response->getStatusCode() === 200) {
        return response()->json([
          'message' => 'Sent push notification!'
        ]);
      }

      throw new Exception('FCM V1 service account key is not configured.');
    } catch (\Throwable $th) {
      return response()->json(['message' => 'Something went wrong.'], 500);
    }
  }
}
