<x-default-layout>
    @section('title')
        Situational Reports
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('incident-reports.index') }}
    @endsection

    @livewire('incident-report.incident-report-list')
</x-default-layout>
