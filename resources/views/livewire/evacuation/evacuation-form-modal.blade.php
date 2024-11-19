<div id="{{ $modalId }}" class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($evacuationId)
                Update
            @else
                Create
            @endif
            Evacuation
        </h3>
        <div class="card-toolbar">
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-danger">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1">
                    </span><span class="path2"></span>
                </i>
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" wire:submit.prevent="save">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Name
                        </label>
                        <div class="input-group">
                            <input wire:model="name" type="text" placeholder="Enter name"
                                class="form-control @if ($errors->has('name')) is-invalid @endif"
                                aria-label="Name" aria-describedby="code-input" />
                        </div>
                        @error('name')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Capacity
                        </label>
                        <div class="input-group">
                            <input wire:model="capacity" type="text" placeholder="Enter capacity"
                                class="form-control @if ($errors->has('capacity')) is-invalid @endif"
                                aria-label="Capacity" aria-describedby="code-input" />
                        </div>
                        @error('capacity')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                    @if(!$user->province_id)
                        @livewire(
                            'components.select.select-province',
                            [
                                'selectedProvince' => $provinceId,
                                'dropdownParent' => $modalId,
                                'dispatchParent' => $this::class,
                                'rootClass' => 'col-lg-12 mb-5',
                                'validator' => ['required', 'exists:provinces,id'],
                            ],
                            key('select-province')
                        )
                    @endif

                    @if(!$user->city_id)
                        @livewire(
                            'components.select.select-municipality',
                            [
                                'provinceId' => $provinceId,
                                'selectedMunicipality' => $cityId,
                                'dropdownParent' => $modalId,
                                'dispatchParent' => $this::class,
                                'rootClass' => 'col-lg-12 mb-5'
                            ],
                            key('select-municipality')
                        )
                    @endif

                    @if(!$user->barangay_id)
                        @livewire(
                            'components.select.select-barangay',
                            [
                                'cityId' => $cityId,
                                'selectedBarangay' => $barangayId,
                                'dropdownParent' => $modalId,
                                'dispatchParent' => $this::class,
                                'rootClass' => 'col-lg-12 mb-5'
                            ],
                            key('select-barangay')
                        )
                    @endif
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Street
                        </label>
                        <div class="input-group">
                            <input wire:model="street" type="text" placeholder="Enter street"
                                class="form-control @if ($errors->has('street')) is-invalid @endif"
                                aria-label="Street" aria-describedby="code-input" />
                        </div>
                        @error('street')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Latitude
                        </label>
                        <div class="input-group">
                            <input wire:model="latitude" type="text" placeholder="Enter latitude"
                                class="form-control @if ($errors->has('latitude')) is-invalid @endif"
                                aria-label="Latitude" aria-describedby="code-input" />
                        </div>
                        @error('latitude')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Longitude
                        </label>
                        <div class="input-group">
                            <input wire:model="longitude" type="text" placeholder="Enter longitude"
                                class="form-control @if ($errors->has('longitude')) is-invalid @endif"
                                aria-label="Longitude" aria-describedby="code-input" />
                        </div>
                        @error('longitude')
                            <strong class="text-danger">
                                {{ $message }}zxc
                            </strong>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="text-end pt-5">
                <button type="reset" class="btn btn-light me-3" aria-label="Close"
                    wire:loading.attr="disabled">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span class="indicator-label" wire:loading.remove wire:target="save">Save</span>
                    <span class="indicator-progress" wire:loading wire:target="save">
                        Saving...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>