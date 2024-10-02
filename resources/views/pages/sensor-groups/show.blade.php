<x-default-layout>
    @section('title')
        Sensor Group Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensorGroups.show', $sensorGroup) }}
    @endsection

    @livewire('sensor-group.sensor-group-details', ['sensorGroupId' => $sensorGroup->id])    
</x-default-layout>
