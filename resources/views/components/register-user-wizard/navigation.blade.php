<nav class="nav nav-tabs mb-3" aria-label="Tabs">
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        @foreach ($steps as $step)
            <button
                class="nav-link {{ $step->isCurrent() ? 'active' : '' }} {{ $step->isPrevious() ? 'cursor-pointer' : '' }}"
                id="nav-{{ $step->id }}-tab" data-bs-toggle="tab" data-bs-target="#nav-{{ $step->id }}"
                type="button" role="tab" aria-controls="nav-{{ $step->id }}"
                aria-selected="{{ $step->isCurrent() ? 'true' : 'false' }}"
                @if ($step->isPrevious()) wire:click="{{ $step->show() }}" @endif>
                {{ $step->label }}
            </button>
        @endforeach
    </div>
</nav>
