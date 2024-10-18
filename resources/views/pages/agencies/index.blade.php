<x-default-layout>
    @section('title')
        Agencies
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('agencies.index') }}
    @endsection

    @livewire('agency.agency-list', key('agency-datatable'))
</x-default-layout>
