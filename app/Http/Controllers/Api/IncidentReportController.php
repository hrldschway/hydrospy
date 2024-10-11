<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\IncidentReportCollection;
use App\Http\Resources\IncidentReportResource;
use App\Models\IncidentReport;
use App\Models\Scopes\AddressScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class IncidentReportController extends Controller
{
    public function create(Request $request)
    {
        try {
            $data = $request->all();

            if (isset($data['message']) && is_array($data['message'])) {
                $data = array_merge($data, $data['message']);
            }

            $validator = Validator::make($data, [
                'user_id' => ['required'],
                'barangay_id' => ['nullable'],
                'city_id' => ['nullable'],
                'province_id' => ['nullable'],
                'details' => ['required'],
                'media' => ['required'],
                'street' => ['nullable'],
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
            $incidentReport->street = $data['street'];
            $incidentReport->province_id = $data['province_id'];
            $incidentReport->city_id = $data['city_id'];
            $incidentReport->barangay_id = $data['barangay_id'];
            $incidentReport->report_at = $data['report_at'];
            $incidentReport->latitude = $data['latitude'];
            $incidentReport->longitude = $data['longitude'];

            // Assign fields only if they exist in the incoming data
            $fields = [
                'user_id', 'details', 'media',
                'street', 'province_id', 'city_id', 'barangay_id',
                'report_at', 'latitude', 'longitude'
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
            ->orderByDesc('report_at')->withoutGlobalScopes([AddressScope::class])->paginate();

        return response()->json(new IncidentReportCollection($incidentReports));
    }
}
