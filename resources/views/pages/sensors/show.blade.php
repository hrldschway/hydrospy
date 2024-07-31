<x-default-layout>
    @section('title')
        {{ $sensor->type }} Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensor.show', $sensor) }}
    @endsection
        
    @livewire('sensor.tabs', ['sensorId' => $sensor->id])
</x-default-layout>