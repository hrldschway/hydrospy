<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TextMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TextMessageController extends Controller
{
  public function syncMessages(Request $request)
  {
    try {
      DB::beginTransaction();
      $validator = Validator::make($request->all(), [
        'messages' => ['bail', 'required', 'array'],
        'messages.*.message' => ['bail', 'required'],
        'messages.*.sender' => ['bail', 'required'],
        'messages.*.is_synced' => ['bail', 'required', 'boolean']
      ]);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      foreach ($unsyncedMessages = $request->messages as $unsyncedMessage) {
        $textMessage = new TextMessage([
          'message' => Arr::get($unsyncedMessage, 'message'),
          'sender' => Arr::get($unsyncedMessage, 'sender'),
          'is_synced' => Arr::get($unsyncedMessage, 'is_synced')
        ]);
        $textMessage->save();
      }
      DB::commit();

      return response()->json([
        'message' => 'Text messages was synced successfully.'
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again.'
      ], 500);
    }
  }
}
