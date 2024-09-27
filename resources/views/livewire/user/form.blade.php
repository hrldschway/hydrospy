<div id="{{ $modalId }}" class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($userId)
                Update
            @else
                Create
            @endif
            User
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
            <div class="form-group">
                <label class="required fw-semibold fs-6 mb-2">
                    Name
                </label>
                <div class="input-group mb-5">
                    <span class="input-group-text">
                        <i class="fa-solid fa-building-columns text-dark"></i>
                    </span>
                    <input wire:model.blur="name" type="text" placeholder="Enter name"
                        class="form-control @if ($errors->has('name')) is-invalid @endif">
                    @error('name')
                        <div id="validationServerUsernameFeedback" class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="required fw-semibold fs-6 mb-2">
                    Email
                </label>
                <div class="input-group mb-5">
                    <span class="input-group-text">
                        <i class="fa-solid fa-building-columns text-dark"></i>
                    </span>
                    <input wire:model.blur="email" type="text" placeholder="Enter email"
                        class="form-control @if ($errors->has('email')) is-invalid @endif">
                    @error('email')
                        <div id="validationServerUsernameFeedback" class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-group mb-5">
                <label class="required fw-semibold fs-6 mb-2">
                    Password
                </label>
                <div class="input-group mb-5">
                    <span class="input-group-text">
                        <i class="fa-solid fa-building-columns text-dark"></i>
                    </span>
                    <input wire:model.blur="password" type="password" placeholder="Enter password"
                        class="form-control @if ($errors->has('password')) is-invalid @endif">
                    @error('password')
                        <div id="validationServerUsernameFeedback" class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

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

            @livewire(
                'components.select.select-municipality',
                [
                    'provinceId' => $provinceId,
                    'selectedMunicipality' => $cityId,
                    'dropdownParent' => $modalId,
                    'dispatchParent' => $this::class,
                    'rootClass' => 'col-lg-12 mb-5',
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
                    'rootClass' => 'col-lg-12 mb-5',
                ],
                key('select-barangay')
            )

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