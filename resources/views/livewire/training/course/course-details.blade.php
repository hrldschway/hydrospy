<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Course Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'training.course.course-form-modal', arguments: { courseId: {{ $course->id }}} })"
                    class="cursor-pointer">
                    <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="table-responsive">
                <table class="table table-rounded table-flush">
                    <tbody>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Name
                            </td>
                            <td>
                                {{ $course->title }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Description
                            </td>
                            <td>
                                {{ $course->description }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Category
                            </td>
                            <td>
                                {{ $course->category->name }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Level
                            </td>
                            <td>
                                {{ $course->level }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @livewire('training.lesson.lesson-list', ['courseId' => $course->id], key('lessons-list'))
</div>
