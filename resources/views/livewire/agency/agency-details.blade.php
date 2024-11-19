<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Agency Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'agency.agency-form-modal', arguments: { agencyId: {{ $agency->id }}} })"
                    class="cursor-pointer me-3">
                    <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
                @if ($agency->photo_url)
                    <a wire:click="confirmDeleteFile({{ $agency->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        Remove Photo
                    </a>
                @else
                    @livewire(
                            'uploads.upload-url',
                        [
                            'model' => $agency,
                            'sourceClass' => get_class($agency),
                            'parentLivewireComponent' => 'agency.agency-details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('profile-photo-' . $agency->id),
                    )
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    @if ($agency->photo_url)
                        <div class="rounded" style="
                            width: 100%; 
                            height: 200px; 
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-image: url('{{ $agency->photo_url }}')"
                            >
                        </div>
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-light-primary rounded" style="height: 200px; width: 100%">
                            <span class="symbol-label text-primary fs-2hx fw-bold">{{ getNameInitials($agency->name) }}</span>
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