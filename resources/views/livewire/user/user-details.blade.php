<div>
    <div class="d-flex flex-column flex-lg-row">
        <div class="flex-column flex-lg-row-auto col-md-6 mb-10">
            <div class="card mb-5 mb-xl-8">
                <div class="card-body">
                    <div class="d-flex flex-center flex-column py-5">
                        <div class="w-100 d-flex justify-content-center">
                            @if($user->profile_photo_path)
                            <div class="d-flex flex-column align-items-center">
                                <!--begin:: Borrower Profile Pic Here-->
                                <a href="{{ $user->profile_photo_path }}" target="_blank" class="mb-2">
                                    <img src="{{ $user->profile_photo_path }}" alt="image" style="
                                            max-height: 150px;
                                            min-height: 150px;
                                            max-width: 150px;
                                            min-width: 150px;
                                            border: 1px solid #eee;
                                            border-radius: 50%;
                                            object-fit: cover;">
                                </a>
                                <!--begin:: Borrower Profile Pic Here-->

                                <a wire:click="confirmDeleteFile({{ $user->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                                    Remove
                                </a>
                            </div>
                            @else
                                <div class="d-flex flex-column align-items-center">
                                    <div class="symbol symbol-150px symbol-circle mb-2 {{ app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', $user->name) }}">
                                        <span class="symbol-label text-primary fs-3">{{ getNameInitials($user->name) }}</span>
                                    </div>

                                    @livewire(
                                            'uploads.upload-url',
                                        [
                                            'model' => $user,
                                            'sourceClass' => get_class($user),
                                            'parentLivewireComponent' => 'user.user-details',
                                            'parentListener' => 'refresh',
                                            'buttonLabel' => 'Upload Image',
                                        ],
                                        key('profile-photo-' . $user->id),
                                    )
                                </div>
                            @endif
                        </div>
                        <span class="fs-3 text-gray-800 fw-bold">{{ $user->name }}</span>
                        <span class="fs-5 text-gray-500 mb-3">{{ $user->email }}</span>
                        <div class="mb-9">
                            @foreach($user->roles as $role)
                                <div class="badge badge-lg badge-light-primary d-inline">{{ ucwords($role->name) }}</div>
                            @endforeach
                        </div>
                    </div>
                    <div class="w-100 d-flex justify-content-center">
                        <div class="w-100 table-responsive">
                            <table class="table table-rounded table-flush">
                                <tbody>
                                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                        <td class="lead align-top" style="width: 25%">
                                            Address:
                                        </td>
                                        <td class="align-top">
                                            {{ $user->address }}
                                        </td>
                                        <td class="text-end" style="width: 10%">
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
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
