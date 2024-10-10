<?php

namespace App\Livewire\IncidentReport;

use App\Models\IncidentReport;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class IncidentReportDetails extends Component
{
    use LivewireAlert;

    public $incidentReport;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($incidentReportId)
    {
        $this->incidentReport = IncidentReport::find($incidentReportId);
    }

    public function render()
    {
        return view('livewire.incident-report.incident-report-details');
    }
}
