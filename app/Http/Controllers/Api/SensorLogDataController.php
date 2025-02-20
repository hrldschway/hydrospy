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
}
