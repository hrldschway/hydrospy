<?php

namespace App\Livewire\Maps;

use App\Models\Evacuation;
use App\Models\IncidentReport;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class OnePinnedMap extends Component
{
    public $modelId;
    public $model;
    public $modelType;

    public function mount($modelId, $modelType)
    {
        $this->model = $this->getMapDetails($modelId)->first();
        $this->modelId = $modelId;
        $this->modelType = $modelType;
    }

    public function getMapDetails($modelId)
    {
        switch ($this->modelType) {
            case IncidentReport::class:
                $query = DB::table('incident_reports')
                    ->select(
                        'users.name as name', 
                        DB::raw('COALESCE(report_types.name, \'\') as report_type'),
                        'latitude', 
                        'longitude'
                    )
                    ->join('users', 'users.id', '=', 'incident_reports.user_id')
                    ->leftJoin('report_types', function ($join) use ($modelId) {
                        $join->on('report_types.id', '=', 'incident_reports.report_type_id')
                              ->where('incident_reports.id', '=', $modelId);
                    })
                    ->where('incident_reports.id', $modelId);
                break;
            case Evacuation::class:
                $query = DB::table('evacuations')
                    ->select(
                        'name',
                        'latitude', 
                        'longitude'
                    )
                    ->where('evacuations.id', $modelId);
                break;
        }

        return $query;
    }

    public function render()
    {
        return view('livewire.maps.one-pinned-map');
    }
}
