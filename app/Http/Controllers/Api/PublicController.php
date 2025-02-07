<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sensor;

class PublicController extends Controller
{
  public function sensorData(Request $request)
  {
    // Get the raw JSON payload as a string.
    $payload = $request->getContent();

    // Decode the JSON payload into an associative array.
    $data = json_decode($payload, true);

    // Extract the sensor code from the JSON. It is assumed that the "code"
    // parameter is nested under the "config" key (e.g., "config": { "code": "AWS-100003" }).
    $sensorCode = isset($data['config']['code']) ? $data['config']['code'] : null;

    $sensor = Sensor::where('code', $sensorCode)->first();

    // Insert the data into the sensor_logs table.
    // Make sure your sensor_logs table has at least "sensor_code" and "message" columns.
    DB::table('sensor_logs')->insert([
        'sensor_id' => $sensor->id,
        'message'     => $payload,
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);

    // Return a JSON response indicating success.
    return response()->json(['message' => 'Data stored successfully'], 201);
  }
}
