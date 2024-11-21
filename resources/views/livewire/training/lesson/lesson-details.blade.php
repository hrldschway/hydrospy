<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Lesson Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'training.lesson.lesson-form-modal', arguments: { courseId: {{ $lesson->course->id }}, lessonId: {{ $lesson->id }}} })"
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
                                Course
                            </td>
                            <td>
                                {{ $lesson->course->title }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Title
                            </td>
                            <td>
                                {{ $lesson->title }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Content
                            </td>
                            <td>
                                {{ $lesson->content }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Duration
                            </td>
                            <td>
                                {{ $lesson->duration }} minutes
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Order
                            </td>
                            <td>
                                {{ $lesson->order }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @livewire('training.card.card-list', ['lessonId' => $lesson->id], key('cards-list'))
</div>
