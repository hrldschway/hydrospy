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
        'messages' => ['bail', 'required', 'json']
      ]);

      $unsyncedMessages = json_decode(Arr::get($validator->validated(), 'messages'));
      foreach ($unsyncedMessages as $unsyncedMessage) {
        $textMessage = new TextMessage([
          'message' => object_get($unsyncedMessage, 'message'),
          'sender' => object_get($unsyncedMessage, 'sender'),
          'is_synced' => object_get($unsyncedMessage, 'is_synced')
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
