<div>
    <div class="card card-custom mb-4">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Agency Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'agency.agency-form-modal', arguments: { agencyId: {{ $agency->id }}} })"
                    class="cursor-pointer">
                    <i class="ki-duotone ki-notepad-edit text-primary fs-2hx">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    @if ($agency->photo_url)
                        <div class="d-flex flex-column align-items-center">
                            <!--begin:: Borrower Profile Pic Here-->
                            <a href="{{ $agency->photo_url }}" target="_blank" class="mb-2">
                                <img src="{{ $agency->photo_url }}" alt="image" style="
                                        max-height: 150px;
                                        min-height: 150px;
                                        max-width: 150px;
                                        min-width: 150px;
                                        border: 1px solid #eee;
                                        object-fit: cover;">
                            </a>
                            <!--begin:: Borrower Profile Pic Here-->

                            <a wire:click="confirmDeleteFile({{ $agency->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                                Remove
                            </a>
                        </div>
                    @else
                        <div class="d-flex flex-column align-items-center">
                            <div class="symbol symbol-150px mb-2 {{ app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', $agency->name) }}">
                                <span class="symbol-label text-primary fs-3">{{ getNameInitials($agency->name) }}</span>
                            </div>
                            @livewire(
                                    'uploads.upload-url',
                                [
                                    'model' => $agency,
                                    'sourceClass' => get_class($agency),
                                    'parentLivewireComponent' => 'agency.agency-details',
                                    'parentListener' => 'refresh',
                                    'buttonLabel' => 'Upload Image',
                                ],
                                key('profile-photo-' . $agency->id),
                            )
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
                    <div class="table-responsive">
                        <table class="table table-rounded table-flush">
                            <tbody>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Type
                                    </td>
                                    <td>
                                        {{ $agency->type }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Name
                                    </td>
                                    <td>
                                        {{ $agency->name }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Contact Number
                                    </td>
                                    <td>
                                        {{ $agency->contact_number }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Website
                                    </td>
                                    <td>
                                        @if($agency->website)
                                            <a href="{{ $agency->website }}" target="_blank">
                                                {{ $agency->website }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Address
                                    </td>
                                    <td>
                                        {{ $agency->address }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Latitude
                                    </td>
                                    <td>
                                        {{ $agency->latitude }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Longitude
                                    </td>
                                    <td>
                                        {{ $agency->longitude }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Location of Agency
                </h3>
            </div>
        </div>
        <div class="card-body">
            @livewire('maps.one-pinned-map', ['modelId' => $agency->id, 'modelType' => get_class($agency)])
        </div>
    </div>
</div>