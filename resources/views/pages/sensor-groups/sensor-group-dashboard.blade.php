<x-default-layout>
    @section('title')
        {{ $sensorGroup->name }} Dashboard
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensorGroups.dashboard', $sensorGroup) }}
    @endsection

    @livewire('sensor-group.sensor-group-dashboard', ['sensorGroupId' => $sensorGroup->id])    
</x-default-layout>
