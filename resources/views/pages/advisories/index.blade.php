<x-default-layout>
    @section('title')
        Advisories
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('advisories.index') }}
    @endsection

    @livewire('advisory.index', key('advisory-datatable'))
</x-default-layout>
