<div id="{{ $modalId }}" class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($agencyId)
                Update
            @else
                Create
            @endif
            Agency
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
                <div class="col-md-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Types
                    </label>
                
                    <div class="input-group d-flex flex-nowrap" wire:ignore>
                        <select wire:model="selectedType" id="select-agency-type" class="form-select">
                            <option value="">Select type</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div> 
                
                    @error('selectedType')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>
                <div class="col-md-6 form-group mb-5">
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
                <div class="col-md-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Contact Number
                    </label>
                    <div class="input-group">
                        <input wire:model="contactNumber" type="text" placeholder="Enter contact number"
                            class="form-control @if ($errors->has('contactNumber')) is-invalid @endif"
                            aria-label="Contact Number" aria-describedby="code-input" />
                    </div>
                    @error('contactNumber')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>
                <div class="col-md-6 form-group mb-5">
                    <label class="fw-semibold fs-6 mb-2">
                        Website
                    </label>
                    <div class="input-group">
                        <input wire:model="website" type="text" placeholder="Enter website (OPTIONAL)"
                            class="form-control @if ($errors->has('website')) is-invalid @endif"
                            aria-label="Website" aria-describedby="code-input" />
                    </div>
                    @error('website')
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
                            'rootClass' => 'col-md-6 mb-5'
                        ],
                        key('select-barangay')
                    )
                @endif
                <div class="col-md-6 form-group mb-5">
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
                
                <div class="col-md-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Latitude
                    </label>
                    <div class="input-group">
                        <input wire:model.blur="latitude" type="text" placeholder="Enter latitude"
                            class="form-control text-end @if ($errors->has('latitude')) is-invalid @endif">
                    </div>
                    @error('latitude')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>
                
                <div class="col-md-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Longitude
                    </label>
                    <div class="input-group">
                        <input wire:model.blur="longitude" type="text" placeholder="Enter longitude"
                            class="form-control text-end @if ($errors->has('longitude')) is-invalid @endif">
                    </div>
                    @error('longitude')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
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