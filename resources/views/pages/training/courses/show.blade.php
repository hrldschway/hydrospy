<x-default-layout>
    @section('title')
        Course Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('trainings.courseDetails', $course) }}
    @endsection

    @livewire('training.course.course-details', ['courseId' => $course->id])    
</x-default-layout>
