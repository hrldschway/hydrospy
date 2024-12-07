<div class="w-100 d-flex align-items-center justify-content-end pe-3">
    <a href="{{ route('text-messages.show', ['textMessage' => $textMessage->id]) }}"
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3"
        title="View details" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-eye fs-2x cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
        </i>			
    </a>
</div>
