<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SensorLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SensorLogController extends Controller
{
  public function create(SensorLogService $sensorLogService, Request $request)
  {
    $validator = Validator::make($request->all(), [
      'code' => ['required_without_all:config.code', 'exists:sensors,code'],
      'config.code' => ['required_without_all:code', 'exists:sensors,code']
    ], [
      'code.required_without_all' => 'Provide the sensor code.',
      'config.code.required_without_all' => 'Provide the sensor code.',
      'code.exists' => 'The sensor code does not exist in the records.',
      'config.code.exists' => 'The sensor code does not exist in the records.'
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $sensorLog = $sensorLogService->processAndStore($request->all());

    return response()->json([
      'message' => 'The sensor log has been created successfully.',
      'data' => $sensorLog
    ]);
  }
}
