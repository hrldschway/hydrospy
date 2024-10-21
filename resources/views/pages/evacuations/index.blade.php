<x-default-layout>
    @section('title')
        Evacuations
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('evacuations.index') }}
    @endsection

    @livewire('evacuation.evacuation-list', key('evacuation-datatable'))
</x-default-layout>
