<?php

namespace App\Livewire\Maps;

use App\Enums\ReportType;
use App\Enums\SensorTypeEnum;
use App\Models\Agency;
use App\Models\Evacuation;
use App\Models\IncidentReport;
use App\Models\Sensor;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class OnePinnedMap extends Component
{
    public $modelId;
    public $model;
    public $modelType;
    public $awsIcon;
    public $fewsIcon;
    public $ssewsIcon;
    public $markerIcon;

    public function mount($modelId, $modelType)
    {
        $this->model = $this->getMapDetails($modelId)->first();
        $this->modelId = $modelId;
        $this->modelType = $modelType;
        $this->awsIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=cloud-sun-rain&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
        $this->fewsIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=tint&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
        $this->ssewsIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=water&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
    }

    public function getMapDetails($modelId)
    {
        $user = auth()->user();

        switch ($this->modelType) {
            case Sensor::class:
                $sensor = Sensor::find($modelId);
                switch ($sensor->type) {
                    case SensorTypeEnum::AUTOMATED_WEATHER_STATION:
                        $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=cloud-sun-rain&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                        break;
                    case SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM:
                        $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=tint&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                        break;
                    case SensorTypeEnum::STORM_SURGE_EARLY_WARNING_SYSTEM:
                        $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23538cd7&icon=water&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                        break;
                }
                $query = DB::table('sensors')
                        ->select('code as name', 'type', 'latitude', 'longitude')
                        ->where('sensors.id', $modelId)
                        ->orderBy('date_installed');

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
                break;
            case IncidentReport::class:
                $incidentReport = IncidentReport::find($modelId);
                if ($incidentReport->report_type == ReportType::INCIDENT_REPORT) {
                    $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23ff003d&icon=exclamation&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                } elseif ($incidentReport->report_type == ReportType::WEATHER_REPORT) {
                    $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23ff003d&icon=cloud&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                }
                $query = DB::table('incident_reports')
                    ->select(
                        DB::raw('COALESCE(users.name, sensors.code) as name'),
                        DB::raw('COALESCE(report_types.name, \'\') as report_type'),
                        'incident_reports.latitude as latitude', 
                        'incident_reports.longitude as longitude'
                    )
                    ->leftJoin('users', function ($join) {
                        $join->on('users.id', '=', 'incident_reports.user_id');
                    })
                    ->leftJoin('sensors', function ($join) {
                        $join->on('sensors.id', '=', 'incident_reports.sensor_id');
                    })
                    ->leftJoin('report_types', function ($join) use ($modelId) {
                        $join->on('report_types.id', '=', 'incident_reports.report_type_id')
                              ->where('incident_reports.id', '=', $modelId);
                    })
                    ->where('incident_reports.id', $modelId);
                break;
            case Evacuation::class:
                $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%2301AC47&icon=warehouse&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                $query = DB::table('evacuations')
                    ->select(
                        'name',
                        'latitude', 
                        'longitude'
                    )
                    ->where('evacuations.id', $modelId);
                break;
            case Agency::class:
                $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%230966fe&icon=building&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
                $query = DB::table('agencies')
                    ->select(
                        'name',
                        'latitude', 
                        'longitude'
                    )
                    ->where('agencies.id', $modelId);
                break;
        }

        return $query;
    }

    public function render()
    {
        return view('livewire.maps.one-pinned-map');
    }
}
