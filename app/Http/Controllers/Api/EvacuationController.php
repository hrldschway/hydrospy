<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EvacuationCollection;
use App\Http\Resources\EvacuationResource;
use App\Models\Evacuation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EvacuationController extends Controller
{
  public function index(Request $request)
  {
    try {
      $evacuations = Evacuation::query();
      if ($request->search) {
        $evacuations = $evacuations->where('name', 'LIKE', '%' . $request->search . '%');
      }
      $evacuations = $evacuations->paginate();
      return response()->json(new EvacuationCollection($evacuations));
    } catch (\Throwable $th) {
      return response()->json([
        'message' => 'Something went wrong. Try again later.'
      ], 500);
    }
  }

  public function show(Request $request)
  {
    if ($evacuation = Evacuation::find($request->evacuation)) {
      try {
        return response()->json([
          'data' => new EvacuationResource($evacuation)
        ]);
      } catch (\Throwable $th) {
        return response()->json([
          'message' => 'Something went wrong. Try again later.'
        ], 500);
      }
    }
    return response()->json([
      'message' => 'Evacuation not found.'
    ], 404);
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['bail', 'required', 'unique:evacuations,name'],
      'street' => ['bail', 'required'],
      'barangay_id' => ['bail', 'required', 'exists:barangays,id'],
      'city_id' => ['bail', 'required', 'exists:cities,id'],
      'province_id' => ['bail', 'required', 'exists:provinces,id'],
      'latitude' => ['bail', 'nullable', 'numeric', 'decimal:2,8'],
      'longitude' => ['bail', 'nullable', 'numeric', 'decimal:2,8']
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    try {
      DB::beginTransaction();
      $evacuation = new Evacuation($validator->validated());
      $evacuation->save();
      DB::commit();
      return response()->json([
        'message' => 'Evacuation has been created.',
        'data' => new EvacuationResource($evacuation)
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Try again later.'
      ], 500);
    }
  }

  public function update(Request $request)
  {
    if ($evacuation = Evacuation::find($request->evacuation)) {
      $validator = Validator::make($request->all(), [
        'name' => ['bail', 'required', 'unique:evacuations,name'],
        'street' => ['bail', 'required'],
        'barangay_id' => ['bail', 'required', 'exists:barangays,id'],
        'city_id' => ['bail', 'required', 'exists:cities,id'],
        'province_id' => ['bail', 'required', 'exists:provinces,id'],
        'latitude' => ['bail', 'nullable', 'numeric', 'decimal:2,8'],
        'longitude' => ['bail', 'nullable', 'numeric', 'decimal:2,8']
      ]);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      try {
        DB::beginTransaction();
        $evacuation->fill($validator->validated());
        $evacuation->save();
        DB::commit();
        return response()->json([
          'data' => new EvacuationResource($evacuation),
          'message' => 'Evacuation has been updated.'
        ], 201);
      } catch (\Throwable $th) {
        DB::rollBack();
        return response()->json([
          'message' => 'Something went wrong. Try again later.'
        ], 500);
      }
    }

    return response()->json([
      'message' => "Evacuation doesn't exist."
    ], 404);
  }

  public function destroy(Request $request)
  {
    if ($evacuation = Evacuation::find($request->evacuation)) {
      try {
        DB::beginTransaction();
        $evacuation->delete();
        DB::commit();
        return response()->json([
          'message' => 'Evacuation has been deleted.'
        ], 200);
      } catch (\Throwable $th) {
        DB::rollBack();
        return response()->json([
          'message' => 'Something went wrong. Try again later.'
        ], 500);
      }
    }
    return response()->json([
      'message' => "Evacuation doesn't exist."
    ], 404);
  }
}
