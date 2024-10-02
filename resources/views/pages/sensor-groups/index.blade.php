<x-default-layout>
    @section('title')
        Sensor Groups
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensorGroup.index') }}
    @endsection

    @livewire('sensor-group.sensor-group-list')
</x-default-layout>
