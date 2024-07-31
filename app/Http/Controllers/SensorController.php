<?php

namespace App\Http\Controllers;

use App\DataTables\SensorLogDataTable;
use App\DataTables\SensorsDataTable;
use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
  public function index(SensorsDataTable $dataTable)
  {
    return $dataTable->render('pages.sensors.index');
  }

  public function show(SensorLogDataTable $dataTable, Sensor $sensor)
  {
    return $dataTable->render('pages.sensors.show', compact('sensor'));
  }

  public function select(Request $request)
  {
    $sensors = Sensor::select('id', 'code as text');

    if ($request->search) {
      $sensors = $sensors->where('code', 'LIKE', '%' . $request->search . '%');
    }

    if ($exceptAttachedFrom = "App\\Models\\{$request->exceptAttachedFromModel}"::find($request->exceptAttachedFrom)) {
      $sensors = $sensors->whereNotIn('id', $exceptAttachedFrom->sensors()->select('sensors.id')->pluck('id'));
    }

    $sensors = $sensors->simplePaginate(5);

    return response()->json([
      'results' => $sensors->items(),
      'hasMorePages' => $sensors->hasMorePages()
    ]);
  }
}
