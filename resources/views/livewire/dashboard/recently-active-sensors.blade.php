<div wire:poll="refresh">
    @foreach ($sensorsWithLatestLog as $sensorLog)
        <div class="d-flex flex-column border-b border-dashed" style="line-height: 12px; padding: 5px">
            <a href="{{ route('sensors.show', $sensorLog->sensor_id) }}" class="text-gray-800 text-hover-primary fw-semibold text-md me-2 text-nowrap">{{ $sensorLog->sensor->code }}</a>
            <span class="text-gray-500 text-uppercase text-sm text-nowrap">{{ date('M-d-Y h:i:s A', strtotime($sensorLog->created_at)) }}</span>
        </div>
    @endforeach
</div>
