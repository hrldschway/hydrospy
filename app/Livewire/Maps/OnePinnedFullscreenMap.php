<?php

namespace App\Livewire\Maps;

use App\Models\Agency;
use App\Models\Evacuation;
use App\Models\IncidentReport;
use Illuminate\Support\Facades\DB;
use LivewireUI\Modal\ModalComponent;

class OnePinnedFullscreenMap extends ModalComponent
{
    public $modelId;
    public $model;
    public $modelType;
    public $markerIcon;

    public function mount($modelId, $modelType)
    {
        $this->model = $this->getMapDetails($modelId)->first();
        $this->modelId = $modelId;
        $this->modelType = $modelType;
    }

    public function getMapDetails($modelId)
    {
        switch ('App\\Models\\' . $this->modelType) {
            case IncidentReport::class:
                $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%23ffbf00&icon=exclamation&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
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
                $this->markerIcon = 'https://api.geoapify.com/v1/icon/?type=material&color=%2301AC47&icon=warehouse&iconType=awesome&apiKey=046c8912f4d542b8ba1ed307abd46028';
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
        return view('livewire.maps.one-pinned-fullscreen-map');
    }
}
