<?php

namespace App\Livewire\IncidentReport;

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

    public function updateDateRangeFilter($value)
    {
        $this->minDate = Arr::get($value, 'minDate');
        $this->maxDate = Arr::get($value, 'maxDate');
    }

    public function updateStatus($value)
    {
        $this->status = $value;
    }

    public function render()
    {
        return view('livewire.incident-report.incident-report-list');
    }
}
