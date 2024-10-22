<div class="w-100 d-flex align-items-center justify-content-end pe-3">
    <a href="{{ route('notifications.show', ['notification' => $notification->id]) }}"
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3"
        title="View details" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-eye fs-2x cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
        </i>			
    </a>
    <a wire:click="$dispatch('openModal', { component: 'notification.notification-form-modal', arguments: { notificationId: {{ $notification->id }}} })" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3" 
        title="Update notification" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>			
    </a>
    <a wire:click="confirmDelete({{ $notification->id }})" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-danger p-0"
        title="Delete notification" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-trash fs-1 cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
            <span class="path4"></span>
            <span class="path5"></span>
        </i>			
    </a>
</div>

