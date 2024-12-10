<nav class="container mx-auto p-3 flex mb-2 bg-gray-100 ">
    @foreach ($steps as $step)
        <div
            class="flex items-center justify-between {{ $step->isCurrent() ? 'text-dark' : 'text-muted' }} p-3 rounded-md mr-4">
            <p class="flex-1 text-lg">{{ $step->label }}</p>
            @if (!$loop->last)
                <i class="bi bi-arrow-right ml-2"></i>
            @endif
        </div>
    @endforeach
</nav>
