<div wire:poll="refresh">
    @foreach ($sensorsWithLatestLog as $sensorLog)
        <div class="d-flex flex-column" style="line-height: 12px">
            <a href="{{ route('sensors.show', $sensorLog->sensor_id) }}" class="text-muted text-hover-primary fw-semibold fs-6 me-2 text-nowrap">{{ $sensorLog->sensor->code }}</a>
            <span class="text-muted text-uppercase text-sm text-nowrap">{{ date('M-d-y h:i:s A', strtotime($sensorLog->created_at)) }}</span>
        </div>
        <div class="separator separator-dashed my-3"></div>
    @endforeach
</div>
