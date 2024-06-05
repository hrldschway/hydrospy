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
}
