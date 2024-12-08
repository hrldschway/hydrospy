<div>
    @include('components.register-user-wizard.navigation')

    <form class="form w-100" wire:submit="register">
        @csrf
        <div class="text-start mb-5">
            <h1 class="text-gray-900 fs-3qx fw-bolder">
                Register User
            </h1>
        </div>

        <div class="fv-row mb-8">
            <input wire:model="name" type="text" placeholder="Name" name="name" autocomplete="off"
                class="form-control bg-transparent @if ($errors->has('name')) is-invalid @endif" required />
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="fv-row mb-8">
            <input wire:model="email" type="text" placeholder="Email" name="email" autocomplete="off"
                class="form-control bg-transparent @if ($errors->has('email')) is-invalid @endif" required />
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="fv-row mb-3">
            <input wire:model="password" type="password" placeholder="Password" name="password" autocomplete="off"
                class="form-control bg-transparent @if ($errors->has('password')) is-invalid @endif" required />
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
            <div></div>
        </div>

        <div class="d-grid mb-10">
            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                <span wire:loading.remove wire:target="register" class="indicator-label">
                    Register
                </span>
                <span wire:loading wire:target="register" class="indicator-progress">
                    Registering...
                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                </span>
            </button>
        </div>
    </form>
</div>
