<div>
    @switch($sensor->type)
        @case(App\Enums\SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM)
                @livewire('sensor.statistics.fews', ['sensorId' => $sensor->id])
            @break
        @case(App\Enums\SensorTypeEnum::AUTOMATED_WEATHER_STATION)
                @livewire('sensor.statistics.aws', ['sensorId' => $sensor->id])
            @break
        @case(App\Enums\SensorTypeEnum::AUTOMATED_RAINFALL_MONITORING_SYSTEM)
                @livewire('sensor.statistics.arms', ['sensorId' => $sensor->id])
            @break
        @case(App\Enums\SensorTypeEnum::STORM_SURGE_EARLY_WARNING_SYSTEM)
                @livewire('sensor.statistics.ssews', ['sensorId' => $sensor->id])
            @break
        @case(App\Enums\SensorTypeEnum::LANDSLIDE_EARLY_WARNING_SYSTEM)
                @livewire('sensor.statistics.lews', ['sensorId' => $sensor->id])
            @break
    @endswitch
</div>