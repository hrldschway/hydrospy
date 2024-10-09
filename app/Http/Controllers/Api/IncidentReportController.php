<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\IncidentReportCollection;
use App\Http\Resources\IncidentReportResource;
use App\Models\IncidentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class IncidentReportController extends Controller
{
    public function create(Request $request)
    {
        try {
            $data = $request->all();

            // Merge the 'message' fields into the main data array
            if (isset($data['message']) && is_array($data['message'])) {
                $data = array_merge($data, $data['message']);
            }

            $validator = Validator::make($data, [
                'user_id' => ['required'],
                'details' => ['required'],
                'media' => ['required'],
                'address' => ['required'],
                'report_at' => ['required', 'date_format:Y-m-d H:i:s'],
                'latitude' => ['required', 'numeric'],
                'latitude' => ['required', 'numeric']
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            DB::beginTransaction();

            $incidentReport = new IncidentReport();
            $incidentReport->user_id = $data['user_id'];
            $incidentReport->details = $data['details'];
            $incidentReport->media = json_encode($data['media']);
            $incidentReport->address = $data['address'];
            $incidentReport->report_at = $data['report_at'];
            $incidentReport->latitude = $data['latitude'];
            $incidentReport->longitude = $data['longitude'];

            // Assign fields only if they exist in the incoming data
            $fields = [
                'wind_direction_degrees', 'wind_direction_label', 'wind_speed_kph',
                'wind_speed_label', 'gust_kph', 'rainfall_mm', 'rainfall_label',
                'soil_moisture', 'temperature', 'humidity', 'barometric_pressure',
                'sea_level_pressure', 'vapor_pressure', 'pressure_trend',
                'lightning_distance_km', 'lightning_event_count'
            ];

            foreach ($fields as $field) {
                if (array_key_exists($field, $data)) {
                    $incidentReport->$field = $data[$field];
                }
            }

            $incidentReport->save();

            DB::commit();

            return response()->json([
                'message' => 'The incident report has been created successfully.',
                'data' => $incidentReport
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'message' => 'Something went wrong. Please try again.',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function show(IncidentReport $incidentReport)
    {
        return response()->json(new IncidentReportResource($incidentReport));
    }

    public function index(Request $request)
    {
        $incidentReports = IncidentReport::where('user_id', $request->user()->id)
            ->orderByDesc('report_at')->paginate();

        return response()->json(new IncidentReportCollection($incidentReports));
    }
}
