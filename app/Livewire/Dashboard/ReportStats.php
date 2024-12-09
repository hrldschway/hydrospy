<?php

namespace App\Livewire\Dashboard;

use App\Enums\IncidentReportStatus;
use App\Enums\ReportType;
use App\Models\IncidentReport;
use Livewire\Component;

class ReportStats extends Component
{
    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function getSituationalReports()
    {
        return IncidentReport::where('status', IncidentReportStatus::ACCEPTED)
            ->where('report_at', '>=', now()->subDays(7));
    }

    public function refresh()
    {
        $this->getSituationalReports();
    }

    public function render()
    {
        $totalSituationalReports = $this->getSituationalReports()->count();

        $totalIncidentReports = $this->getSituationalReports()
            ->where('report_type', ReportType::INCIDENT_REPORT)
            ->count();
            
        $totalWeatherReports = $this->getSituationalReports()
            ->where('report_type', ReportType::WEATHER_REPORT)
            ->count();

        return view('livewire.dashboard.report-stats', 
            compact(
                'totalSituationalReports',
                'totalIncidentReports',
                'totalWeatherReports'
            )
        );
    }
}
