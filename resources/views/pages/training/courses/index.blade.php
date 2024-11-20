<x-default-layout>
    @section('title')
        Courses
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('trainings.courses') }}
    @endsection

    @livewire('training.course.course-list')
</x-default-layout>
