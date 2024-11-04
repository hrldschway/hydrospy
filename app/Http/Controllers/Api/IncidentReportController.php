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
use Closure;

class IncidentReportController extends Controller
{
  public function create(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'user_id' => ['bail', 'required', 'exists:users,id'],
        'barangay_id' => ['nullable'],
        'city_id' => ['nullable'],
        'province_id' => ['nullable'],
        'details' => ['required', function (string $attr, string $value, Closure $fail) use ($request) {
          if ($alreadyExists = IncidentReport::where('details', $value)
            ->where('barangay_id', $request->barangay_id)
            ->where('city_id', $request->city_id)
            ->where('province_id', $request->province_id)
            ->where('report_at', $request->report_at)
            ->exists()
          ) {
            $fail('The incident has already been reported.');
          }
        }],
        'media' => ['required'],
        'street' => ['nullable'],
        'report_at' => ['bail', 'required', 'date_format:Y-m-d H:i:s'],
        'latitude' => ['bail', 'required', 'numeric'],
        'longitude' => ['bail', 'required', 'numeric']
      ]);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      DB::beginTransaction();
      $incidentReport = new IncidentReport();
      $incidentReport->fill($validator->validated());
      $incidentReport->save();
      DB::commit();

      return response()->json([
        'message' => 'The incident report has been created successfully.',
        'data' => new IncidentReportResource($incidentReport)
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
