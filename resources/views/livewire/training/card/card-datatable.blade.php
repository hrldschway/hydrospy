<div class="w-100 d-flex align-items-center justify-content-end pe-3">
    <a href="{{ route('trainings.cardDetails', ['card' => $card->id]) }}"
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3"
        title="View details" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-eye fs-2x cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
        </i>			
    </a>
    <a wire:click="$dispatch('openModal', { component: 'training.card.card-form-modal', arguments: { lessonId: {{ $lesson->id }}, cardId: {{ $card->id }}} })" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 me-3"
        title="Update card" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>			
    </a>
    <a wire:click="confirmDelete({{ $card->id }})" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-danger p-0"
        title="Delete card" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-trash fs-1 cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
            <span class="path4"></span>
            <span class="path5"></span>
        </i>			
    </a>
</div>