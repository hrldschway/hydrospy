<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SensorLogCollection;
use App\Http\Resources\SensorLogResource;
use App\Http\Resources\SensorResource;
use App\Models\Sensor;
use App\Models\SensorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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

  public function latestLog(Request $request, Sensor $sensor)
  {
    $latestLog = SensorLog::where('sensor_id', $sensor->id)
      ->latest()->first();

    return response()->json(['data' => new SensorLogResource($latestLog)]);
  }

  public function sensorLogs(Request $request, Sensor $sensor)
  {
    try {
      $sensorLogs = SensorLog::where('sensor_id', $sensor->id);
      if ($request->date) {
        $sensorLogs = $sensorLogs->whereDate('created_at', Carbon::parse($request->date)->foramt('Y-m-d'));
      }
      $sensorLogs = $sensorLogs->paginate();

      return response()->json([
        'data' => new SensorLogCollection($sensorLogs)
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'message' => 'Something went wrong. Please try again later.'
      ], 500);
    }
  }

  public function subscribeToSensor(Request $request, Sensor $sensor)
  {
    if ($sensor->users()->where('user_id', $request->user()->id)->exists()) {
      return response()->json([
        'message' => 'You are already subscribed to this sensor.'
      ], 400);
    }

    $sensor->users()->attach($request->user()->id);

    return response()->json([
      'message' => 'You have successfully subscribed to this sensor.'
    ]);
  }

  public function unsubscribeFromSensor(Request $request, Sensor $sensor)
  {
    if ($sensor->users()->where('user_id', $request->user()->id)->doesntExist()) {
      return response()->json([
        'message' => 'You are not subscribed to this sensor.'
      ], 400);
    }

    $sensor->users()->detach($request->user()->id);

    return response()->json([
      'message' => 'You have successfully unsubscribed from this sensor.'
    ]);
  }
}
