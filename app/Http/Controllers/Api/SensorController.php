<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SensorResource;
use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
  public function searchByCode(string $code)
  {
    if ($sensor = Sensor::where('code', $code)->first()) {
      return response()->json([
        'data' => new SensorResource($sensor)
      ]);
    } else {
      return response()->json(['message' => 'Sensor doesn\'t exists.'], 404);
    }
  }

  public function show(Sensor $sensor)
  {
    try {
      return response()->json([
        'data' => new SensorResource($sensor)
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'message' => $th
      ], 500);
    }
  }
}
