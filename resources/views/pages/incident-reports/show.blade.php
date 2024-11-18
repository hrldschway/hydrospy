<x-default-layout>
    @section('title')
        Situational Report Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('incident-reports.show', $incidentReport) }}
    @endsection

    @livewire('incident-report.incident-report-details', ['incidentReportId' => $incidentReport->id])    
</x-default-layout>
