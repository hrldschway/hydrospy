<x-default-layout>
    @section('title')
        Text Messages
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('text-messages.index') }}
    @endsection

    @livewire('text-message.text-message-list', key('text-message-list'))
</x-default-layout>
