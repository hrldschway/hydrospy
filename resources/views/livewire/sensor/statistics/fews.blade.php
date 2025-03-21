<div wire:poll.60s="refresh">
    <div class="flood">
        <div class="flood-columns">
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

                    <div class="flood-level {{ $classes }}" data-bs-toggle="popover" data-bs-trigger="hover"
                        data-bs-placement="top" data-bs-content="Threshold: {{ $threshold }}">
                        <div class="level-text">
                            LEVEL {{ $i }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="thresholds-column">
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
                    @endphp
                    <div class="threshold-box">
                        Threshold: <strong>{{ $threshold }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .flood {
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .flood-columns {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .flood-container {
            border: 5px solid #acacac;
            border-radius: 12px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
            min-width: 300px;
        }

        .flood-level {
            min-height: 75px;
            min-width: 250px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            font-size: 1rem;
            text-align: center;
        }

        .thresholds-column {
            display: flex;
            flex-direction: column;
            gap: 50px;
            justify-content: center;
            align-items: flex-start;
            flex: 1;
            min-width: 200px;
        }

        .threshold-box {
            background-color: #f9f9f9;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #333;
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.1);
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .flood-columns {
                flex-direction: column;
                align-items: center;
            }

            .flood-container,
            .thresholds-column {
                width: 100%;
                max-width: 100%;
                align-items: center;
            }

            .thresholds-column {
                gap: 15px;
                margin-top: 10px;
            }

            .threshold-box {
                width: auto;
                text-align: center;
            }
        }
    </style>
</div>
