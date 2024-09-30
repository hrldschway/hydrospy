<div>
    <form class="form w-100" wire:submit="login">
        @csrf
        <div class="text-start mb-5">
            <h1 class="text-gray-900 fs-3qx fw-bolder">
                Sign In
            </h1>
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

        <div class="form-check">
            <input wire:model="remember" name="remember" class="form-check-input" type="checkbox" value="" id="flexCheckChecked" />
            <label class="form-check-label" for="flexCheckChecked">
                Remember me
            </label>
        </div>

        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
            <div></div>
        </div>

        <div class="d-grid mb-10">
            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                <span wire:loading.remove wire:target="login" class="indicator-label">
                    Sign In
                </span>
                <span wire:loading wire:target="login" class="indicator-progress">
                    Signing In...
                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                </span>
            </button>
        </div>
    </form>
</div>

@script
    <script>
        Livewire.on('login-user', ({
            data
        }) => {
            axios.post(@this.loginRoute, data).then(response => {
                if (response) {
                    location.href = @this.dashboardRoute;
                }
            });
        })
    </script>
@endscript
