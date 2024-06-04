<?php

namespace App\Http\Controllers;

use App\DataTables\SensorsDataTable;
use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index(SensorsDataTable $dataTable)
    {
        return $dataTable->render('pages.sensors.index');
    }

    public function show(Sensor $sensor)
    {
        return view('pages.sensors.show', compact('sensor'));
    }
}
