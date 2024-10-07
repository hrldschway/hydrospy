<?php

namespace App\Http\Controllers;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function getUsers()
    {
        return User::orderBy('name');
    }

    public function index()
    {
        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);
        $usersCount = $this->getUsers()->count();
        $activeUsers = $this->getUsers()->take(6)->get();
        $allUsers = $this->getUsers()->get();

        $sensorsCount = Sensor::count();
        $fewsSensorsCount = Sensor::where('type', SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM)->count();
        $awsSensorsCount = Sensor::where('type', SensorTypeEnum::AUTOMATED_WEATHER_STATION)->count();
        $ssewsSensorsCount = Sensor::where('type', SensorTypeEnum::STORM_SURGE_EARLY_WARNING_SYSTEM)->count();
        $lewsSensorsCount = Sensor::where('type', SensorTypeEnum::LANDSLIDE_EARLY_WARNING_SYSTEM)->count();

        $installedSensors = $this->installedSensors($fewsSensorsCount, $ssewsSensorsCount, $awsSensorsCount, $lewsSensorsCount);

        $sensorLogs = SensorLog::latest()->take(3)->get();

        return view('pages/dashboards.index', 
            compact(
                'activeUsers', 
                'usersCount', 
                'allUsers', 
                'sensorsCount',
                'fewsSensorsCount',
                'awsSensorsCount',
                'ssewsSensorsCount',
                'lewsSensorsCount',
                'installedSensors',
                'sensorLogs'
            )
        );
    }

    public function installedSensors($fewsSensorsCount, $awsSensorsCount, $ssewsSensorsCount,  $lewsSensorsCount)
    {
        return app()->chartjs
            ->name('levelOne')
            ->type('doughnut')
            ->size(['width' => 100, 'height' => 100])
            ->datasets([
                [
                    'backgroundColor' =>  ['#17C653', '#1B84FF', '#F6C000', '#7239EA'],
                    'data' => [$fewsSensorsCount, $awsSensorsCount, $ssewsSensorsCount, $lewsSensorsCount],
                    'fill' => true,
                ]
            ])->options([]);
    }

    public function fullscreenMap()
    {
        return view('pages.dashboards.map-fullscreen');
    }
}
