<x-default-layout>
    @section('title')
        Incident Reports
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('incident-reports.index') }}
    @endsection

    @livewire('incident-report.incident-report-list')
</x-default-layout>
