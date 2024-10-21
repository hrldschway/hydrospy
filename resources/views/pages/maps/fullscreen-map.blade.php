<x-blank-layout>
    @section('title')
        Fullscreen Map
    @endsection

    @livewire('maps.one-pinned-fullscreen-map', ['modelId' => $modelId, 'modelType' => $modelType])
</x-blank-layout>