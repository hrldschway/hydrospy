<div class="w-100 d-flex align-items-center justify-content-end pe-3">
    <a href="{{ route('evacuations.show', $evacuation->id) }}"
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3"
        title="View details" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-eye fs-2x cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
        </i>			
    </a>
    <a wire:click="$dispatch('openModal', { component: 'evacuation.evacuation-form-modal', arguments: { evacuationId: {{ $evacuation->id }}} })" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3"
        title="Update evacuation" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>			
    </a>
    <a wire:click="confirmDelete({{ $evacuation->id }})" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-danger p-0">			
        <i class="ki-duotone ki-trash fs-1 cursor-pointer"
        title="Delete evacuation" data-bs-toggle="tooltip">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
            <span class="path4"></span>
            <span class="path5"></span>
        </i>			
    </a>
</div>
