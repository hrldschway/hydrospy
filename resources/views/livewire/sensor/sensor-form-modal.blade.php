<div id="{{ $modalId }}" class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($sensorId)
                Update
            @else
                Create
            @endif
            Sensor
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
                <div class="col-lg-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Code
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" id="code-input">
                            <i class="fas fa-barcode text-dark"></i>
                        </span>
                        <input wire:model="code" type="text" placeholder="Enter code"
                            class="form-control @if ($errors->has('code')) is-invalid @endif" aria-label="Code"
                            aria-describedby="code-input" />
                    </div>

                    @error('code')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>

                <div class="col-lg-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2" for="type-select">
                        Type
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" id="type-input">
                            <i class="fa-solid fa-tag text-dark"></i>
                        </span>
                        <select wire:model.blur="type"
                            class="form-select @if ($errors->has('type')) is-invalid @endif" aria-label="Type">
                            <option value="{{ null }}">Select sensor type</option>
                            @foreach ($sensorTypes as $sensorType)
                                <option value="{{ $sensorType }}">{{ $sensorType }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('type')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>

                @livewire(
                    'components.select.select-province',
                    [
                        'selectedProvince' => $provinceId,
                        'dropdownParent' => $modalId,
                        'dispatchParent' => $this::class,
                        'rootClass' => 'col-lg-6 mb-5',
                        'validator' => ['required', 'exists:provinces,id'],
                    ],
                    key('select-province')
                )

                @livewire(
                    'components.select.select-municipality',
                    [
                        'provinceId' => $provinceId,
                        'selectedMunicipality' => $cityId,
                        'dropdownParent' => $modalId,
                        'dispatchParent' => $this::class,
                        'rootClass' => 'col-lg-6 mb-5',
                    ],
                    key('select-municipality')
                )

                @livewire(
                    'components.select.select-barangay',
                    [
                        'cityId' => $cityId,
                        'selectedBarangay' => $barangayId,
                        'dropdownParent' => $modalId,
                        'dispatchParent' => $this::class,
                        'rootClass' => 'col-lg-6 mb-5',
                    ],
                    key('select-barangay')
                )

                <div class="col-lg-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Street
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-location-dot text-dark"></i>
                        </span>
                        <input wire:model.blur="street" type="text" placeholder="Enter street"
                            class="form-control @if ($errors->has('street')) is-invalid @endif">
                    </div>
                    @error('street')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>

                <div class="col-lg-6 mb-5">
                    <div class="form-group mb-2">
                        <label class="required fw-semibold fs-6 mb-2">
                            End User
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-building-columns text-dark"></i>
                            </span>
                            <input wire:model.blur="endUser" type="text" placeholder="Enter end user"
                                class="form-control @if ($errors->has('endUser')) is-invalid @endif">
                        </div>
                        @error('endUser')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6 mb-5">
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Date
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-calendar text-dark"></i>
                            </span>
                            <input wire:model.blur="dateInstalled" type="date"
                                class="form-control @if ($errors->has('dateInstalled')) is-invalid @endif">
                        </div>
                        @error('dateInstalled')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2" for="type-select">
                        Features
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" id="type-input">
                            <i class="fa-solid fa-list text-dark"></i>
                        </span>
                        <select wire:model.blur="features"
                            class="form-select @if ($errors->has('features')) is-invalid @endif " aria-label="Type">
                            <option value="{{ null }}">Select features type</option>
                            @foreach ($featuresTypes as $featuresType)
                                <option value="{{ $featuresType }}">{{ $featuresType }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('features')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>

                <div class="col-lg-6 form-group mb-5">
                    <label class="required fw-semibold fs-6 mb-2">
                        Warranty
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa-solid fa-award text-dark"></i>
                        </span>
                        <input wire:model.blur="warranty" type="number" placeholder="Enter warranty"
                            class="form-control @if ($errors->has('warranty')) is-invalid @endif">
                    </div>
                    @error('warranty')
                        <strong class="text-danger">
                            {{ $message }}
                        </strong>
                    @enderror
                </div>

                <div class="form-group mb-5">
                    <label class="fw-semibold fs-6 mb-2">
                        Coordinates
                    </label>
                    <div class="row">
                        <div class="col-lg-6 mb-2">
                            <div class="input-group">
                                <span class="input-group-text text-dark">
                                    Latitude
                                </span>
                                <input wire:model.blur="latitude" type="text" placeholder="Enter latitude"
                                    class="form-control text-end @if ($errors->has('latitude')) is-invalid @endif">
                            </div>
                            @error('latitude')
                                <strong class="text-danger">
                                    {{ $message }}
                                </strong>
                            @enderror
                        </div>

                        <div class="col-lg-6">
                            <div class="input-group">
                                <span class="input-group-text text-dark">
                                    Longitude
                                </span>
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
                </div>
            </div>

            <!--begin::Actions-->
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
            <!--end::Actions-->
        </form>
    </div>
</div>
