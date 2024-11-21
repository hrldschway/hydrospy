<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Lessons
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <button onclick="Livewire.dispatch('openModal', { component: 'training.lesson.lesson-form-modal', arguments: { courseId: {{ $course->id }}} })"
                    class="btn btn-light-primary">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    Add Lesson
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('training.lesson.lesson-datatable', ['courseId' => $course->id], key('lessons-datatable'))
    </div>
</div>
