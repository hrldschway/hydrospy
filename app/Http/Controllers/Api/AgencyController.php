<?php

namespace App\Http\Controllers\Api;

use App\Enums\AgencyType;
use App\Http\Controllers\Controller;
use App\Http\Resources\AgencyCollection;
use App\Http\Resources\AgencyResource;
use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AgencyController extends Controller
{
  public function index(Request $request)
  {
    $agencies = Agency::query();
    if ($request->search) {
      $agencies = $agencies->where('name', 'LIKE', '%' . $request->search . '%');
    }

    if ($request->type) {
      $agencies->where('type', $request->type);
    }

    $agencies = $agencies->paginate();
    return response()->json(new AgencyCollection($agencies));
  }

  public function agencyTypes()
  {
    $values = AgencyType::getValues();
    $keys = AgencyType::getKeys();

    $agencyTypes = array_combine($keys, $values);

    return response()->json($agencyTypes);
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['bail', 'required'],
      'type' => ['bail', 'required'],
      'contact_number' => ['bail', 'required'],
      'website' => ['bail', 'nullable'],
      'street' => ['bail', 'required'],
      'barangay_id' => ['bail', 'required', 'exists:barangays,id'],
      'city_id' => ['bail', 'required', 'exists:cities,id'],
      'province_id' => ['bail', 'required', 'exists:provinces,id'],
      'latitude' => ['bail', 'required', 'numeric', 'between:-90,90'],
      'longitude' => ['bail', 'required', 'numeric', 'between:-180,180']
    ]);

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
      DB::beginTransaction();
      $agency = new Agency($validator->validated());
      $agency->save();
      DB::commit();

      return response()->json([
        'message' => 'Agency has been created.',
        'data' => new AgencyResource($agency)
      ]);
    } catch (\Throwable $th) {
      dump($th);
      DB::rollBack();
      return response()->json(['message' => 'Something went wrong. Please try again later.'], 500);
    }
  }

  public function update(Request $request, Agency $agency)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['bail', 'required'],
      'type' => ['bail', 'required'],
      'contact_number' => ['bail', 'required'],
      'website' => ['bail', 'nullable'],
      'street' => ['bail', 'required'],
      'barangay_id' => ['bail', 'required', 'exists:barangays,id'],
      'city_id' => ['bail', 'required', 'exists:cities,id'],
      'province_id' => ['bail', 'required', 'exists:provinces,id'],
      'latitude' => ['bail', 'required', 'numeric', 'between:-90,90'],
      'longitude' => ['bail', 'required', 'numeric', 'between:-180,180']
    ]);

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
      DB::beginTransaction();
      $agency->fill($validator->validated());
      $agency->save();
      DB::commit();

      return response()->json([
        'message' => 'Agency has been created.',
        'data' => new AgencyResource($agency)
      ]);
    } catch (\Throwable $th) {
      dump($th);
      DB::rollBack();
      return response()->json(['message' => 'Something went wrong. Please try again later.'], 500);
    }
  }

  public function show(Request $request)
  {
    if ($agency = Agency::find($request->agency)) {
      return response()->json([
        'data' => new AgencyResource($agency)
      ]);
    }
    return response()->json(['message' => 'Agency not found.'], 404);
  }

  public function destroy(Agency $agency)
  {
    try {
      DB::beginTransaction();
      $agency->delete();
      DB::commit();
      return response()->json(['message' => 'Agency has been deleted.']);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again later.'
      ], 500);
    }
  }
}
