<x-default-layout>
    @section('title')
        Card Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('trainings.cardDetails', $card) }}
    @endsection

    @livewire('training.card.card-details', ['lessonId' => $card->lesson->id, 'cardId' => $card->id])    
</x-default-layout>
