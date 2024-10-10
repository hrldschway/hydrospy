<x-default-layout>
    @section('title')
        Report Types
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('incident-reports.index') }}
    @endsection

    @livewire('incident-report.report-type.report-type-list')
</x-default-layout>
