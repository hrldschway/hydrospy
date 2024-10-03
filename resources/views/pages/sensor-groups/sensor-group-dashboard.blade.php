<x-blank-layout>
    @section('title')
        {{ $sensorGroup->name }} Dashboard
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensorGroups.dashboard', $sensorGroup) }}
    @endsection

    @livewire('sensor-group.sensor-group-dashboard', ['sensorGroupId' => $sensorGroup->id])    
</x-blank-layout>
