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
    $provinces = Province::select('province_id as id', 'name as text');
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
    $provinceId =  $request->province ? Str::padLeft($request->province, 4, '0') : null;
    $municipalities = City::select('city_id as id', 'name as text');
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
    $cityId = $request->city ? Str::padLeft($request->city, 6, '0') : null;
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
