<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\Province;
use Yajra\Address\Entities\City;

class AddressController extends Controller
{
  public function getProvinces(Request $request)
  {
    $provinces = Province::select('id', 'name as text');
    if ($request->search) {
      $provinces = $provinces->where('name', 'LIKE', '%' . $request->search . '%');
    }
    $provinces = $provinces->simplePaginate(5);
    return response()->json([
      'results' => $provinces->items(),
      'hasMorePages' => $provinces->hasMorePages()
    ]);
  }

  public function getMunicipalities(Request $request)
  {
    $provinceId = Province::selectRaw("LPAD(province_id, 4, '0') as province_id")
      ->where('id', $request->province)->pluck('province_id')->first();
    $municipalities = City::select('id', 'name as text');
    if ($request->search) {
      $municipalities = $municipalities->where('name', 'LIKE', '%' . $request->search . '%');
    }
    $municipalities = $municipalities->when(
      $isProvinceId = Province::where('province_id', $provinceId)->exists(),
      function ($query) use ($provinceId) {
        $query->where('province_id',  $provinceId);
      }
    );
    $municipalities = $municipalities->simplePaginate(5);
    return response()->json([
      'results' => $municipalities->items(),
      'hasMorePages' => $municipalities->hasMorePages()
    ]);
  }

  public function getBarangays(Request $request)
  {
    $cityId = City::selectRaw('LPAD(city_id, 6, 0) AS city_id')
      ->where('id', $request->city)->pluck('city_id')->first();
    $barangays = Barangay::select('id', 'name as text');
    if ($request->search) {
      $barangays = $barangays->where('name', 'LIKE', '%' . $request->search . '%');
    }
    $barangays = $barangays->when(
      $isCityId = City::where('city_id', $cityId)->exists(),
      function ($query) use ($cityId) {
        $query->where('city_id', $cityId);
      }
    );
    $barangays = $barangays->simplePaginate(5);
    return response()->json([
      'results' => $barangays->items(),
      'hasMorePages' => $barangays->hasMorePages()
    ]);
  }
}
