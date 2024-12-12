<div class="w-100 d-flex align-items-center justify-content-end pe-3">
    <a href="{{ route('sensors.show', ['sensor' => $sensor->id]) }}"
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
        title="View details" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-eye fs-2x cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
            <span class="path3"></span>
        </i>			
    </a>
    @if(auth()->user()->hasAnyRole(['Super Admin']))
        <a wire:click="$dispatch('openModal', { component: 'sensor.sensor-form-modal', arguments: { sensorId: {{ $sensor->id }}} })" 
            class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0 ms-2"
            title="Update sensor" data-bs-toggle="tooltip">			
            <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>			
        </a>
        <a wire:click="confirmDelete({{ $sensor->id }})" 
            class="app-engage-btn app-engage-btn-toggle-off text-hover-danger p-0 ms-3"
            title="Delete sensor" data-bs-toggle="tooltip">			
            <i class="ki-duotone ki-trash fs-1 cursor-pointer">
                <span class="path1"></span>
                <span class="path2"></span>
                <span class="path3"></span>
                <span class="path4"></span>
                <span class="path5"></span>
            </i>			
        </a>
    @endif
    @if($sensor->type == App\Enums\SensorTypeEnum::AUTOMATED_WEATHER_STATION)
        @if(auth()->user()->pinned_sensor_id == $sensor->id)
            <a wire:click="unpin({{ $sensor->id }})"
                class="app-engage-btn app-engage-btn-toggle-off p-0 ms-3"
                title="Unpin sensor" data-bs-toggle="tooltip">			
                <i class="ki-duotone ki-pin fs-1 cursor-pointer text-primary">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>		
            </a>
        @else
            <a wire:click="pin({{ $sensor->id }})"
                class="app-engage-btn app-engage-btn-toggle-off p-0 ms-3"
                title="Pin sensor" data-bs-toggle="tooltip">			
                <i class="ki-duotone ki-pin fs-1 cursor-pointer">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>		
            </a>
        @endif
    @endif
</div>