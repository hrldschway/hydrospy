<div id="{{ $modalId }}">
    @include('components.register-user-wizard.navigation')

    <div class="space-y-4">
        <form class="form w-100" wire:submit="submit">
            @csrf

            <div class="fv-row mb-8">
                @livewire(
                    'components.select.select-province',
                    [
                        'selectedProvince' => $provinceId,
                        'dropdownParent' => $modalId,
                        'dispatchParent' => $this::class,
                        'validator' => ['required', 'exists:provinces,id'],
                    ],
                    key('select-province')
                )
                @error('provinceId')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="fv-row mb-8">
                @livewire(
                    'components.select.select-municipality',
                    [
                        'provinceId' => $provinceId,
                        'selectedMunicipality' => $cityId,
                        'dropdownParent' => $modalId,
                        'dispatchParent' => $this::class,
                    ],
                    key('select-municipality')
                )
                @error('cityId')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="fv-row mb-8">
                @livewire(
                    'components.select.select-barangay',
                    [
                        'cityId' => $cityId,
                        'selectedBarangay' => $barangayId,
                        'dropdownParent' => $modalId,
                        'dispatchParent' => $this::class,
                    ],
                    key('select-barangay')
                )
                @error('barangayId')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                <div></div>
            </div>

            <div class="d-grid mb-10">
                <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                    <span wire:loading.remove wire:target="submit" class="indicator-label">
                        Submit
                    </span>
                    <span wire:loading wire:target="submit" class="indicator-progress">
                        Submitting...
                        <span class="spinner-border spinner-border-sm align-middle ms-2">
                        </span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
