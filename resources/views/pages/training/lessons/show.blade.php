<x-default-layout>
    @section('title')
        Lesson Details  
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('trainings.lessonDetails', $lesson) }}
    @endsection

    @livewire('training.lesson.lesson-details', ['lessonId' => $lesson->id])    
</x-default-layout>
