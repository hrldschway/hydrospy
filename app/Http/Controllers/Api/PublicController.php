<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicController extends Controller
{
  public function sensorData(Request $request)
  {
    if (collect($request->all())->isEmpty()) {
      return response()->json(['message' => 'No data passed.'], 422);
    }

    return response()->json(['message' => 'Success'], 200);
  }
}
