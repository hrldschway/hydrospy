<div>
    <div class="card card-custom mb-4">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Advisory Details
                </h3>
            </div>
            <div class="card-toolbar">
                <button wire:click="sendNotification" wire:loading.attr="disabled" wire:target="sendNotification"
                    class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-bs-placement="top"
                    title="Send Notification" @if ($advisory->is_sent) disabled @endif>
                    <i class="ki-duotone ki-send">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div wire:loading wire:target="sendNotification">
                        Sending Notification...
                    </div>
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-rounded table-flush">
                    <tbody>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Title
                            </td>
                            <td>
                                {{ $advisory->title }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Details
                            </td>
                            <td>
                                {!! nl2br($advisory->details) !!}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Date Published
                            </td>
                            <td>
                                {{ date('F j, Y', strtotime($advisory->date_published)) }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Is Visible?
                            </td>
                            <td>
                                @if ($advisory->is_visible)
                                    <i wire:click="uncheck({{ $advisory->id }})" data-title="Turn off visibility"
                                        data-toggle="tooltip"
                                        class="ki-duotone ki-check-square cursor-pointer fs-2x text-success">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                @else
                                    <i wire:click="check({{ $advisory->id }})" data-title="Turn on visibility"
                                        data-toggle="tooltip"
                                        class="ki-duotone ki-cross-square cursor-pointer fs-2x text-danger">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <div class="card-label">
                    Images
                </div>
            </div>
            <div class="card-toolbar">
                @if ($files->count() < 5)
                    @livewire(
                        'uploads.upload-photo',
                        [
                            'fileId' => $advisory->id,
                            'fileType' => get_class($advisory),
                            'parentLivewireComponent' => 'uploads.upload-image',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('advisory-image-' . $advisory->id)
                    )
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach ($files as $file)
                    <div class="col-md-4 mb-6">
                        <div class="advisory-images" style="background-image: url({{ $file->url }})">
                            <i wire:click="delete({{ $file->id }})" class="fa-solid fa-trash fs-2 text-danger delete-btn cursor-pointer"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <style>
        .advisory-images {
            width: 100%;
            z-index: 1;
            max-height: 200px;
            min-height: 200px;
            margin-right: 15px;
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px,
                rgba(60, 64, 67, 0.15) 0px 2px 6px 2px;
        }

        .delete-btn {
            top: 10px;
            right: 10px;
            position: absolute;
            z-index: 99;
        }
    </style>
</div>
