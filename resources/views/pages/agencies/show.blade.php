<x-default-layout>
    @section('title')
        Agency Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('agencies.show', $agency) }}
    @endsection

    @livewire('agency.agency-details', ['agencyId' => $agency->id], key('agency-details'))
</x-default-layout>
