<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Evacuation Center Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'evacuation.evacuation-form-modal', arguments: { evacuationId: {{ $evacuation->id }}} })"
                    class="cursor-pointer me-3">
                    <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
                @if ($evacuation->photo_url)
                    <a wire:click="confirmDeleteFile({{ $evacuation->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        Remove Photo
                    </a>
                @else
                    @livewire(
                            'uploads.upload-url',
                        [
                            'model' => $evacuation,
                            'sourceClass' => get_class($evacuation),
                            'parentLivewireComponent' => 'evacuation.evacuation-details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('profile-photo-' . $evacuation->id),
                    )
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    @if ($evacuation->photo_url)
                        <div class="rounded" style="
                            width: 100%; 
                            height: 200px; 
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-image: url('{{ $evacuation->photo_url }}')"
                            >
                        </div>
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-light-primary rounded" style="height: 200px; width: 100%">
                            <span class="symbol-label text-primary fs-2hx fw-bold">{{ getNameInitials($evacuation->name) }}</span>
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
                                        {{ $evacuation->name }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Capacity
                                    </td>
                                    <td>
                                        {{ formattedNumber($evacuation->capacity) }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Address
                                    </td>
                                    <td>
                                        {{ $evacuation->address }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Latitude
                                    </td>
                                    <td>
                                        {{ $evacuation->latitude }}
                                    </td>
                                </tr>
                                <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                                    <td class="lead align-middle" style="width: 20%">
                                        Longitude
                                    </td>
                                    <td>
                                        {{ $evacuation->longitude }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Amenities
                </h3>
            </div>
    
            <div class="card-toolbar">
                <button wire:click="$dispatch('openModal', { component: 'evacuation.amenity.amenity-form-modal', arguments: { evacuationId: {{ $evacuation->id }}} })"
                    class="btn btn-sm text-center btn-primary" type="button">
                    Add Amenity
                </button>
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                    <thead>
                        <th class="text-uppercase fw-bold text-muted">
                            Name
                        </th>
                        <th class="text-uppercase fw-bold text-muted">
                        </th>
                    </thead>
                    <tbody>  
                        @foreach ($amenities as $amenity)
                            <tr>
                                <td>
                                    {{ $amenity->name }}
                                </td>  
                                <td class="text-end">
                                    <span wire:click="$dispatch('openModal', { component: 'evacuation.amenity.amenity-form-modal', arguments: { evacuationId: {{ $evacuation->id }}, amenityId: {{ $amenity->id }}} })" 
                                        class="cursor-pointer me-2"
                                        title="Delete amenity" data-bs-toggle="tooltip">
                                        {!! getIcon('notepad-edit', 'text-hover-primary fs-3', '', 'i') !!}
                                    </span>
                                    <span wire:click="delete({{ $amenity->id }})" class="cursor-pointer"
                                        title="Delete amenity" data-bs-toggle="tooltip">
                                        {!! getIcon('trash', 'text-hover-danger fs-3', '', 'i') !!}
                                    </span>
                                </td>    
                            </tr>
                        @endforeach                
                    </tbody>
                </table>
            </div>
    
            @if ($amenities->isEmpty())
                <div class="d-flex flex-column justify-content-center gap-5">
                    <span class="text-center">
                        <i class="fa-duotone fa-solid fa-user fs-5x"></i>
                    </span>
                    <div class="text-center">
                        <h4 class="lead">
                            No Amenities Associated with this Evacuation Center
                        </h4>
                    </div>
                </div>
            @endif
    
            @if (method_exists($amenities, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $amenities->links() }}
                </div>
            @endif
        </div>
    </div>  

    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Location of Evacuation Center
                </h3>
            </div>
        </div>
        <div class="card-body">
            @livewire('maps.one-pinned-map', ['modelId' => $evacuation->id, 'modelType' => get_class($evacuation)])
        </div>
    </div>
</div>