<x-default-layout>
    @section('title')
        Advisory Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('advisories.show', $advisory) }}
    @endsection

    @livewire('advisory.advisory-details', ['advisoryId' => $advisory->id], key('advisory-details'))
</x-default-layout>
