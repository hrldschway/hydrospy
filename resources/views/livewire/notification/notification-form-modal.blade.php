<div id="{{ $modalId }}" class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($notificationId)
                Update
            @else
                Create
            @endif
            Notification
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
                            Title
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" id="code-input">
                                <i class="fas fa-barcode text-dark"></i>
                            </span>
                            <input wire:model="title" type="text" placeholder="Enter title"
                                class="form-control @if ($errors->has('title')) is-invalid @endif"
                                aria-label="Title" aria-describedby="code-input" />
                        </div>
                        @error('title')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>

                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Message
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-message text-dark"></i>
                                {{-- <i class="fa-solid fa-building-columns text-dark"></i> --}}
                            </span>

                            <textarea wire:model.blur="message" placeholder="Enter message" rows="7"
                                class="form-control @if ($errors->has('message')) is-invalid @endif" aria-label="With textarea"></textarea>
                        </div>
                        @error('message')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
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
