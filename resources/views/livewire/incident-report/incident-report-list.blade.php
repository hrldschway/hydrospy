<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Situational Reports
        </div>
        <div class="card-toolbar">
            @if($totalSituationalReports > 0)
                <a href="{{ route('incident-reports.incidentReportSummary', ['min_date' => $minDate, 'max_date' => $maxDate, 'status' => $status]) }}" target="_blank" class="btn btn-sm btn-primary">
                    <i class="fa fa-print"></i>
                    PRINT SUMMARY REPORT
                </a>
            @endif
        </div>
    </div>

    <div class="card-body">
        @livewire('incident-report.incident-report-datatable', key('incident-report-datatable'))
    </div>
</div>
