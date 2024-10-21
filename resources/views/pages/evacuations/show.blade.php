<x-default-layout>
    @section('title')
        Evacuation Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('evacuations.show', $evacuation) }}
    @endsection

    @livewire('evacuation.evacuation-details', ['evacuationId' => $evacuation->id], key('evacuation-details'))
</x-default-layout>
