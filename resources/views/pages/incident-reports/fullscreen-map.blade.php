<x-blank-layout>
    @section('title')
        Incident Report Fullscreen Map
    @endsection

    @livewire('maps.one-pinned-fullscreen-map', ['modelId' => $incidentReport->id, 'modelType' => get_class($incidentReport)])
</x-blank-layout>
