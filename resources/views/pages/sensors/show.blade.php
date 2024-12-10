<x-default-layout>
    @section('title')
        {{ $sensor->type }} Details
        <span class="fw-normal text-sm text-gray-600">{{ $sensor->address }}</span>
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensor.show', $sensor) }}
    @endsection
        
    @livewire('sensor.tabs', ['sensorId' => $sensor->id])
</x-default-layout>