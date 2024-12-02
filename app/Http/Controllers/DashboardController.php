<?php

namespace App\Http\Controllers;

use App\Enums\IncidentReportStatus;
use App\Enums\ReportType;
use App\Enums\SensorTypeEnum;
use App\Models\IncidentReport;
use App\Models\Notification;
use App\Models\Sensor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function getUsers()
    {
        $user = Auth::user();
        $query =  User::orderBy('name');

        if ($user->barangay_id != null) {
            $query->where('barangay_id', $user->barangay_id)
                ->where('city_id', $user->city_id)
                ->where('province_id', $user->province_id);
        }

        if ($user->city_id != null && $user->barangay_id == null) {
            $query->where('city_id', $user->city_id)
                ->where('province_id', $user->province_id);
        }

        if ($user->province_id != null && $user->city_id == null && $user->barangay_id == null) {
            $query->where('province_id', $user->province_id);
        }

        return $query;
    }

    public function getSituationalReports()
    {
        return IncidentReport::where('status', IncidentReportStatus::ACCEPTED)
                    ->where('report_at', '>=', now()->subDays(7));
    }

    public function getNotifications()
    {
        return Notification::where('is_sent', 1);
    }

    public function index()
    {
        $totalSituationalReports = $this->getSituationalReports()->count();

        $totalIncidentReports = $this->getSituationalReports()->where('report_type', ReportType::INCIDENT_REPORT)->count();
        $totalWeatherReports = $this->getSituationalReports()->where('report_type', ReportType::WEATHER_REPORT)->count();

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

        $totalSentNotifications = $this->getNotifications()->count();
        $todaysSentNotifications = $this->getNotifications()->whereDate('schedule_at', Carbon::today()->format('Y-m-d'))->count();

        return view('pages/dashboards.index', 
            compact(
                'totalSituationalReports',
                'totalIncidentReports',
                'totalWeatherReports',
                'activeUsers', 
                'usersCount', 
                'allUsers', 
                'sensorsCount',
                'fewsSensorsCount',
                'awsSensorsCount',
                'ssewsSensorsCount',
                'lewsSensorsCount',
                'installedSensors',
                'totalSentNotifications',
                'todaysSentNotifications'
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

    public function mapFullscreen()
    {
        return view('pages.dashboards.map-fullscreen');
    }

    public function fullscreenMap($modelId, $modelType)
    {
        return view('pages.maps.fullscreen-map', compact('modelId', 'modelType'));
    }
}
