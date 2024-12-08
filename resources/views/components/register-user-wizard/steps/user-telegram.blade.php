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
            <a href="{{ $telegramLink }}" target="_blank" class="btn btn-primary">
                Subscribe to Telegram
            </a>
        </div>
    </div>
</div>
