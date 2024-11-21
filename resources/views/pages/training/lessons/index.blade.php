<x-default-layout>
    @section('title')
        Lessons
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('trainings.lessons') }}
    @endsection

    @livewire('training.lesson.lesson-list')
</x-default-layout>
