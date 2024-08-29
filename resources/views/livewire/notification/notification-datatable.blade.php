<div class="d-inline-flex justify-content-center align-items-center px-5">
    <a href="{{ route('notifications.show', ['notification' => $notification->id]) }}">
        <i class="fa-solid fa-eye me-2 fa-2x"></i>
    </a>
    <button
        wire:click="$dispatch('openModal', { component: 'notification.notification-form-modal', arguments: { notificationId: {{ $notification->id }}} })">
        <i class="fa-solid fa-pen-to-square me-2 fa-2x"></i>
    </button>
    <button wire:click="confirmDelete({{ $notification->id }})">
        <i class="fa-solid fa-trash fa-2x"></i>
    </button>
</div>
