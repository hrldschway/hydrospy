<x-default-layout>
    @section('title')
        Sensor
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensor.index') }}
    @endsection

    @livewire('sensor.sensor-list', key('sensor-list'))
</x-default-layout>
