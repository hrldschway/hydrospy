<x-default-layout>
    @section('title')
        Advisories
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('advisories.index') }}
    @endsection

    @livewire('advisory.advisory-list', key('advisory-datatable'))
</x-default-layout>
