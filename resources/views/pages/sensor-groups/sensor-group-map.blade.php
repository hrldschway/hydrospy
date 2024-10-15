<x-blank-layout>
    @section('title')
         Sensor Group Fullscreen Map
    @endsection

    @livewire('maps.multi-pinned-fullscreen-map', ['sensorGroupId' => $sensorGroup->id])
</x-blank-layout>
