<div>
    @include('components.register-user-wizard.navigation')

    <div class="container mx-auto p-8">
        <h1 class="h1 font-bold text-center mb-4">
            Thank you for registering!
        </h1>
        <p class="text-lg text-center mb-8">
            You're now able to receive notifications from HydroSpy App
        </p>
        <div class="text-center">
            <a href="{{ $telegramLink }}" target="_blank" class="btn btn-primary sm:mb-2">
                Subscribe to Telegram
            </a>
            <a href={{ route('index') }} class="btn btn-primary">
                <i class="fa fa-home"></i>Go Home
            </a>
        </div>
    </div>
</div>
