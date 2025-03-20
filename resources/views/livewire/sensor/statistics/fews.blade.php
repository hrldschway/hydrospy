<div wire:poll.60s="refresh">
    @if ($sensorLog)
        <div class="flood">
            <div class="flood-container">
                @for ($i = 6; $i >= 1; $i--)
                    @php
                        $classes = 'text-dark bg-secondary';
                        if ($sensorLog->water_level >= $i) {
                            $classes = match (true) {
                                $sensorLog->water_level <= 2 => 'text-white bg-primary',
                                $sensorLog->water_level <= 4 => 'text-white bg-warning',
                                default => 'text-white bg-danger',
                            };
                        }
                    @endphp
                    <div class="flood-container-level {{ $classes }}">
                        LEVEL {{ $i }}
                    </div>
                @endfor
            </div>
        </div>
    @endif

    {{-- Uncomment these when you want to show charts --}}
    {{-- <div class="row mb-6">
      @foreach (array_chunk($charts, 3, true) as $chartGroup)
          <div class="row mb-6">
              @foreach ($chartGroup as $chart)
                  <div class="col-md-4">
                      <div style="width:100%;">
                          {!! $chart->render() !!}
                      </div>
                  </div>
              @endforeach
          </div>
      @endforeach
  </div> --}}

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
