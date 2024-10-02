<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($sensorGroupId)
                Update
            @else
                Create
            @endif
            Sensor Group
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
        <form method="POST" wire:submit.prevent="save" wire:keydown.enter="save">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Name
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" id="code-input">
                                <i class="fas fa-barcode text-dark"></i>
                            </span>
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
