<?php

namespace App\Livewire\IncidentReport;

use App\Enums\IncidentReportStatus;
use App\Models\IncidentReport;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Arr;

class IncidentReportList extends Component
{
    public $minDate, $maxDate, $status;

    protected function getListeners()
    {
        return [
            'updateDateRangeFilter',
            'updateStatus'
        ];
    }

    public function mount()
    {
        $this->minDate = Carbon::parse(now())->subDays(7)->format('Y-m-d');
        $this->maxDate = Carbon::parse(now())->format('Y-m-d');
    }

    public function updateDateRangeFilter($value)
    {
        $this->minDate = Arr::get($value, 'minDate');
        $this->maxDate = Arr::get($value, 'maxDate');
    }

    public function getTotalReports()
    {
        return IncidentReport::whereBetween('report_at', [$this->minDate, $this->maxDate])
            ->where('status', IncidentReportStatus::ACCEPTED)
            ->count();
    }

    public function updateStatus($value)
    {
        $this->status = $value;
    }

    public function render()
    {
        $totalSituationalReports = $this->getTotalReports();

        return view('livewire.incident-report.incident-report-list', 
            compact('totalSituationalReports')
        );
    }
}
