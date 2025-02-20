<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\SensorLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SensorLogDataController extends Controller
{
  public function create(Request $request, SensorLogService $sensorLogService)
  {
    $validator = Validator::make($request->all(), [
      'code' => ['required_without_all:config.code', 'exists:sensors,code'],
      'config.code' => ['required_without_all:code', 'exists:sensors,code'],
      'config.datetime' => ['unique:sensor_logs,log_at']
    ], [
      'code.required_without_all' => 'Provide the sensor code.',
      'config.code.required_without_all' => 'Provide the sensor code.',
      'code.exists' => 'The sensor code does not exist in the records.',
      'config.code.exists' => 'The sensor code does not exist in the records.',
      'config.datetime.unique' => 'A sensor log already exists for that date and time.'
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $sensorLog = $sensorLogService->processAndStore($request->all());

    return response()->json([
      'message' => 'The sensor log has been created successfully.',
      'data' => $sensorLog
    ], 201);
  }

  protected function getWindSpeedLabel($windSpeed)
  {
    if ($windSpeed < 1) {
      return "Calm";
    } elseif ($windSpeed <= 5) {
      return "Light Air";
    } elseif ($windSpeed <= 11) {
      return "Light Breeze";
    } elseif ($windSpeed <= 19) {
      return "Gentle Breeze";
    } elseif ($windSpeed <= 28) {
      return "Moderate Breeze";
    } elseif ($windSpeed <= 38) {
      return "Fresh Breeze";
    } elseif ($windSpeed <= 49) {
      return "Strong Breeze";
    } elseif ($windSpeed <= 61) {
      return "Near Gale";
    } elseif ($windSpeed <= 74) {
      return "Gale";
    } elseif ($windSpeed <= 88) {
      return "Severe Gale";
    } elseif ($windSpeed <= 102) {
      return "Storm";
    } elseif ($windSpeed <= 117) {
      return "Violent Storm";
    } else {
      return "Hurricane Force";
    }
  }
}
