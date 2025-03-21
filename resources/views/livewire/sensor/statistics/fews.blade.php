<div wire:poll.60s="refresh">
    <div class="flood">
        <div class="flood-container">
            @foreach (array_reverse($sensorLog->getAttributes()) as $column => $value)
                @php
                    $i = match ($column) {
                        'level_one' => 1,
                        'level_two' => 2,
                        'level_three' => 3,
                        'level_four' => 4,
                        'level_five' => 5,
                        'level_six' => 6,
                    };
                    $label = match ($i) {
                        1 => 'Level One',
                        2 => 'Level Two',
                        3 => 'Level Three',
                        4 => 'Level Four',
                        5 => 'Level Five',
                        6 => 'Level Six',
                    };
                    $threshold = $sensorThresholds[$label]->value ?? 'N/A';
                    $classes = $value
                        ? match (true) {
                            $i <= 2 => 'text-white bg-primary',
                            $i <= 4 => 'text-white bg-warning',
                            default => 'text-white bg-danger',
                        }
                        : 'text-dark bg-secondary';
                @endphp

                <div class="flood-container-level {{ $classes }}" data-bs-toggle="popover" data-bs-trigger="hover"
                    data-bs-placement="top" data-bs-content="Threshold: {{ $threshold }}">
                    LEVEL {{ $i }}
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .flood {
            min-width: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
        }

        .flood-container {
            width: 50%;
            border: 5px solid #acacac;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            row-gap: 5px;
            padding: 5px;
        }

        .flood-container-level {
            min-height: 75px;
            width: 100%;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 600;
        }
    </style>
</div>
