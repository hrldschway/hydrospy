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
                    class="cursor-pointer me-3">
                    <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
                @if ($course->thumbnail)
                    <a wire:click="confirmDeleteFile({{ $course->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        Remove Photo
                    </a>
                @else
                    @livewire(
                            'uploads.upload-url',
                        [
                            'model' => $course,
                            'sourceClass' => get_class($course),
                            'parentLivewireComponent' => 'course.course-details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('profile-photo-' . $course->id),
                    )
                @endif
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="row">
                <div class="col-md-3">
                    @if ($course->thumbnail)
                        <div class="rounded" style="
                            width: 100%; 
                            height: 200px; 
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-image: url('{{ $course->thumbnail }}')"
                            >
                        </div>
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-light-primary rounded" style="height: 200px; width: 100%">
                            <span class="symbol-label text-primary fs-2hx fw-bold">{{ getNameInitials($course->title) }}</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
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
        </div>
    </div>
    @livewire('training.lesson.lesson-list', ['courseId' => $course->id], key('lessons-list'))
</div>
