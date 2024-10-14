<?php

namespace App\Livewire\Maps;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class OnePinnedMap extends Component
{
    public $incidentReport;

    public function mount($incidentReportId)
    {
        $this->incidentReport = $this->getIncidentReport($incidentReportId)->first();
    }

    public function getIncidentReport($incidentReportId)
    {
        $query = DB::table('incident_reports')
            ->select(
                'users.name as user_name', 
                'report_types.name as report_type', 
                'latitude', 
                'longitude'
            )
            ->join('users', 'users.id', '=', 'incident_reports.user_id')
            ->join('report_types', 'report_types.id', '=', 'incident_reports.report_type_id')
            ->where('incident_reports.id', $incidentReportId);

        return $query;
    }

    public function render()
    {
        return view('livewire.maps.one-pinned-map');
    }
}
