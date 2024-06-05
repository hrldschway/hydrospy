<div class="card shadow-sm">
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
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Code
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text" id="code-input">
                                <i class="fas fa-barcode text-dark"></i>
                            </span>
                            <input wire:model="code" type="text" placeholder="Enter code"
                                class="form-control @if ($errors->has('code')) is-invalid @endif" aria-label="Code"
                                aria-describedby="code-input" />
                            @error('code')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
        
                    <!--begin::Input group-->
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2" for="type-select">
                            Type
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text" id="type-input">
                                <i class="fa-solid fa-tag text-dark"></i>
                            </span>
                            <select wire:model.blur="type" class="form-select @if ($errors->has('type')) is-invalid @endif" aria-label="Type">
                                <option value="{{ null }}">Select sensor type</option>
                                @foreach ($sensorTypes as $sensorType)
                                    <option value="{{ $sensorType }}">{{ $sensorType }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <!--end::Input group-->
        
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Owner
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text">
                                <i class="fa-solid fa-building-columns text-dark"></i>
                            </span>
                            <input wire:model.blur="owner" type="text" placeholder="Enter owner"
                                class="form-control @if ($errors->has('owner')) is-invalid @endif">
                            @error('owner')
                                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Municipality
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text">
                                <i class="fa-solid fa-map text-dark"></i>
                            </span>
                            <input wire:model.blur="municipality" type="text" placeholder="Enter municipality"
                                class="form-control @if ($errors->has('municipality')) is-invalid @endif">
                            @error('municipality')
                                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Address
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text">
                                <i class="fa-solid fa-location-dot text-dark"></i>
                            </span>
                            <input wire:model.blur="address" type="text" placeholder="Enter address"
                                class="form-control @if ($errors->has('address')) is-invalid @endif">
                            @error('address')
                                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Date
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text">
                                <i class="fa-solid fa-calendar text-dark"></i>
                            </span>
                            <input wire:model.blur="dateInstalled" type="date"
                                class="form-control @if ($errors->has('dateInstalled')) is-invalid @endif">
                            @error('dateInstalled')
                                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2">
                            Warranty
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text">
                                <i class="fa-solid fa-award text-dark"></i>
                            </span>
                            <input wire:model.blur="warranty" type="number" placeholder="Enter warranty"
                                class="form-control @if ($errors->has('warranty')) is-invalid @endif">
                            @error('warranty')
                                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label class="required fw-semibold fs-6 mb-2" for="type-select">
                            Features
                        </label>
                        <div class="input-group mb-5">
                            <span class="input-group-text" id="type-input">
                                <i class="fa-solid fa-list text-dark"></i>
                            </span>
                            <select wire:model.blur="features" class="form-select @if ($errors->has('features')) is-invalid @endif " aria-label="Type">
                                <option value="{{ null }}">Select features type</option>
                                @foreach ($featuresTypes as $featuresType)
                                    <option value="{{ $featuresType }}">{{ $featuresType }}</option>
                                @endforeach
                            </select>
                            @error('features')
                                <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
    
                <div class="form-group">
                    <label class="fw-semibold fs-6 mb-2">
                        Coordinates
                    </label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group mb-5">
                                <span class="input-group-text text-dark">
                                    Latitude
                                </span>
                                <input wire:model.blur="latitude" type="text" placeholder="Enter latitude"
                                    class="form-control @if ($errors->has('latitude')) is-invalid @endif">
                                @error('latitude')
                                    <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group mb-5">
                                <span class="input-group-text text-dark">
                                    Longitude
                                </span>
                                <input wire:model.blur="longitude" type="text" placeholder="Enter longitude"
                                    class="form-control @if ($errors->has('longitude')) is-invalid @endif">
                                @error('longitude')
                                    <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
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