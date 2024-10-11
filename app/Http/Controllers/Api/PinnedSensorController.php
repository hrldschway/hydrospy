<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PinnedSensorCollection;
use App\Models\PinnedSensor;
use App\Models\Sensor;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PinnedSensorController extends Controller
{
  public function pinSensor(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'sensor_id' => ['bail', 'required', 'exists:sensors,id', function (string $attribute, mixed $value, Closure $fail) {
          if ($alreadyPinned = PinnedSensor::where('sensor_id', $value)->exists()) {
            $fail('Sensor is already pinned.');
          }
        }]
      ], [
        'sensor_id.required' => 'Provide the sensor you want to pin.',
        'sensor_id.exists' => 'Provide a valid sensor.'
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
      }

      DB::beginTransaction();
      $pinnedSensor = new PinnedSensor();
      $pinnedSensor->user_id = $request->user()->id;
      $pinnedSensor->sensor_id = $request->sensor_id;
      $pinnedSensor->save();
      DB::commit();

      return response()->json([
        'message' => 'The sensor has been pinned.'
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again.'
      ], 500);
    }
  }

  public function unpinSensor(Request $request)
  {
    try {
      $pinnedSensor = PinnedSensor::where('sensor_id', $request->sensor_id)->first();

      if (!$pinnedSensor) {
        return response()->json([
          'message' => 'Selected sensor is not pinned.'
        ], 500);
      }

      DB::beginTransaction();
      $pinnedSensor->delete();
      DB::commit();

      return response()->json([
        'message' => 'The sensor is no longer pinned.'
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again.'
      ], 500);
    }
  }

  public function index(Request $request)
  {
    try {
      $sensors = DB::table('sensors')
        ->selectRaw('COUNT(sensors.id) as stat')
        ->selectRaw('sensors.type as label')
        ->join('pinned_sensors', 'pinned_sensors.sensor_id', 'sensors.id')
        ->where('pinned_sensors.user_id', object_get($request->user(), 'id'))
        ->groupBy('sensors.type')
        ->get();

      return response()->json([
        'data' => $sensors
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'message' => 'Something went wrong. Please try again.'
      ], 500);
    }
    $user = User::find(auth()->user()->id);
    $pinnedSensors = $user->pinnedSensors()->orderByDesc('created_at')->paginate();

    return response()->json(new PinnedSensorCollection($pinnedSensors));
  }

  public function getPinnedSensorLocations(Request $request)
  {
    $pinnedSensorLocations = Sensor::selectRaw("TRIM(TRAILING '.' FROM TRIM(TRAILING '0' from sensors.latitude)) AS latitude")
      ->selectRaw("TRIM(TRAILING '.' FROM TRIM(TRAILING '0' from sensors.longitude)) AS longitude")
      ->selectRaw(" CONCAT(
          COALESCE(sensors.street, ''),
          CASE WHEN cities.name IS NOT NULL THEN CONCAT(', ', cities.name) ELSE '' END,
          CASE WHEN provinces.name IS NOT NULL THEN CONCAT(', ', provinces.name) ELSE '' END
      ) AS label")
      ->join('pinned_sensors', function ($join) use ($request) {
        $join->on('sensors.id', '=', 'pinned_sensors.sensor_id')
          ->where('pinned_sensors.user_id', object_get($request->user(), 'id'));
      })
      ->leftJoin('cities', 'cities.id', 'sensors.city_id')
      ->leftJoin('provinces', 'provinces.id', 'sensors.province_id')
      ->whereNotNull('latitude')
      ->whereNotNull('longitude')
      ->get();

    return response()->json([
      'data' => $pinnedSensorLocations
    ]);
  }
}
