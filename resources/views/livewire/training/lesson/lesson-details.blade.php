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
                    class="cursor-pointer me-3">
                    <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
                @if ($lesson->media)
                    <a wire:click="confirmDeleteFile({{ $lesson->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        Remove Photo
                    </a>
                @else
                    @livewire(
                            'uploads.upload-url',
                        [
                            'model' => $lesson,
                            'sourceClass' => get_class($lesson),
                            'parentLivewireComponent' => 'lesson.lesson-details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('profile-photo-' . $lesson->id),
                    )
                @endif
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="row">
                <div class="col-md-3">
                    @if ($lesson->media)
                        @php
                            $data = json_decode($lesson->media, true);
                            $cdnUrl = $data['cdnUrl'];
                        @endphp
                        <div class="rounded" style="
                            width: 100%; 
                            height: 200px; 
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-image: url('{{ $cdnUrl }}')"
                            >
                        </div>
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-light-primary rounded" style="height: 200px; width: 100%">
                            <span class="symbol-label text-primary fs-2hx fw-bold">{{ getNameInitials($lesson->title) }}</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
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
        </div>
    </div>
    @livewire('training.card.card-list', ['lessonId' => $lesson->id], key('cards-list'))
</div>
