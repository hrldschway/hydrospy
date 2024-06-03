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
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-primary">
                <i class="ki-duotone ki-cross fs-1"><span class="path1">
                    </span><span class="path2"></span>
                </i>
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" wire:submit.prevent="save">
            <div class="form-group">
                <label class="required fw-semibold fs-6 mb-2">
                    Code
                </label>
                <div class="input-group mb-5">
                    <span class="input-group-text" id="code-input">
                        <i class="fas fa-barcode"></i>
                    </span>
                    <input wire:model.blur="code" type="text" placeholder="SPRINTY-ABCDE12345"
                        class="form-control @if ($errors->has('code')) is-invalid @endif" aria-label="Code"
                        aria-describedby="code-input" required />
                    @error('code')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!--begin::Input group-->
            <div class="form-group">
                <label class="required fw-semibold fs-6 mb-2" for="type-select">Type</label>
                <div class="input-group mb-5">
                    <select wire:model.blur="type" class="form-select" aria-label="Type">
                        @foreach ($sensorTypes as $sensorType)
                            <option value="{{ $sensorType }}">{{ $sensorType }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <!--end::Input group-->

            <div class="form-group">
                <label class="fw-semibold fs-6 mb-2">
                    Owner
                </label>
                <div class="input-group has-validation mb-5">
                    <span class="input-group-text">
                        <i class="far fa-lightbulb text-dark"></i>
                    </span>
                    <input wire:model.blur="code" type="text"
                        class="form-control @if ($errors->has('code')) is-invalid @endif" required>
                    @error('code')
                        <div id="validationServerUsernameFeedback" class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!--begin::Actions-->
            <div class="text-center pt-15">
                <button type="reset" class="btn btn-light me-3" aria-label="Close"
                    wire:loading.attr="disabled">Discard</button>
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
