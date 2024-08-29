<x-default-layout>
    @section('title')
        Text Message Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('text-messages.show', $textMessage) }}
    @endsection

    @livewire('text-message.text-message-details', ['textMessageId' => $textMessage->id], key('text-message-details'))
</x-default-layout>
