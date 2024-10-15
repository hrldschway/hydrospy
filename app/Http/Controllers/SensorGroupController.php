<?php

namespace App\Http\Controllers;

use App\Models\SensorGroup;

class SensorGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.sensor-groups.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(SensorGroup $sensorGroup)
    {
        return view('pages.sensor-groups.show', compact('sensorGroup'));
    }

    public function dashboard(SensorGroup $sensorGroup)
    {
        return view('pages.sensor-groups.sensor-group-dashboard', compact('sensorGroup'));
    }

    public function fullscreenMap(SensorGroup $sensorGroup)
    {
        return view('pages.sensor-groups.sensor-group-map', compact('sensorGroup'));
    }
}
