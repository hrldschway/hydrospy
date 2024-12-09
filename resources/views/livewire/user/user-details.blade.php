<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap" style="border-bottom: 0">
            <div class="card-title">
                <h3 class="card-label">
                    User Details
                </h3>
            </div>
            <div class="card-toolbar">
                @if(auth()->user()->hasAnyRole(['Super Admin']))
                    <span wire:click="$dispatch('openModal', { component: 'user.form', arguments: { userId: {{ $user->id }}} })"
                        class="cursor-pointer me-3">
                        <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </span>
                @endif
                @if ($user->profile_photo_path)
                    <a wire:click="confirmDeleteFile({{ $user->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        Remove Photo
                    </a>
                @else
                    @livewire(
                            'uploads.upload-url',
                        [
                            'model' => $user,
                            'sourceClass' => get_class($user),
                            'parentLivewireComponent' => 'user.user-details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('profile-photo-' . $user->id),
                    )
                @endif
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="row">
                <div class="col-md-3">
                    @if ($user->profile_photo_path)
                        <div style="
                            width: 200px; 
                            height: 200px; 
                            border-radius: 50%;
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-image: url('{{ $user->profile_photo_path }}')"
                            >
                        </div>
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-primary" 
                            style="width: 200px; height: 200px; border-radius: 50%;">
                            <span class="symbol-label text-white fs-2hx fw-bold">{{ getNameInitials($user->name) }}</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
                    <div class="table-responsive">
                        <table class="table table-rounded table-flush">
                            <tbody>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Name
                                    </td>
                                    <td>
                                        {{ $user->name }}
                                    </td>
                                    <td></td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Email
                                    </td>
                                    <td>
                                        {{ $user->email }}
                                    </td>
                                    <td></td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-top" style="width: 25%">
                                        Address:
                                    </td>
                                    <td class="align-top">
                                        {{ $user->address }}
                                    </td>
                                    <td class="text-end" style="width: 10%">
                                        @if(auth()->user()->hasAnyRole(['Super Admin']))
                                            <button wire:click="$dispatch('openModal', { component: 'user.address-form', arguments: { userId: {{ $user->id }} } })" href="#" class="">
                                                @if ($user->address == null)
                                                    <span class="menu-icon" data-kt-element="icon">
                                                        <i class="ki-duotone ki-message-add fs-2">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                            <span class="path3"></span>
                                                        </i>
                                                    </span>
                                                @else
                                                    <span class="menu-icon" data-kt-element="icon">
                                                        <i class="ki-duotone ki-message-edit fs-2">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                    </span>
                                                @endif
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Joined Date
                                    </td>
                                    <td>
                                        {{ $user->created_at->format('M d, Y h:i a') }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
