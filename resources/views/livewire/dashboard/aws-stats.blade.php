<div wire:poll.60s="refresh">
    <div class="d-flex flex-column justify-content-between h-100">
        <div class="d-flex align-items-center mb-3">
            <i class="fa-solid fa-cloud-sun-rain text-primary fs-4x ms-n1 me-3"></i>
            <div class="text-gray-900 fw-bolder fs-2x mb-1">
                @if ($latestAwsData)
                    {{ formattedNumber($latestAwsData->temperature) }}
                    <span class="text-gray-500">°C</span>
                @else
                    No Data
                @endif
            </div>
        </div>

        <div class="d-flex flex-column">
            <div class="d-flex align-items-center mb-1">
                <span class="text-gray-500">Precipitation:&nbsp;</span>
                <span class="text-gray-800">
                    @if ($latestAwsData)
                        {{ formattedNumber($latestAwsData->precipitation_percentage) }}
                        <span class="text-gray-500">%</span>
                    @else
                        No Data
                    @endif
                </span>
            </div>
            <div class="d-flex align-items-center mb-1">
                <span class="text-gray-500">Humidity:&nbsp;</span>
                <span class="text-gray-800">
                    @if ($latestAwsData)
                        {{ formattedNumber($latestAwsData->humidity) }}
                        <span class="text-gray-500">%</span>
                    @else
                        No Data
                    @endif
                </span>
            </div>
            <div class="d-flex align-items-center mb-1">
                <span class="text-gray-500">Wind Speed:&nbsp;</span>
                <span class="text-gray-800">
                    @if ($latestAwsData)
                        {{ formattedNumber($latestAwsData->wind_speed_kph) }}
                        <span class="text-gray-500">kph</span>
                    @else
                        No Data
                    @endif
                </span>
            </div>
            <span class="text-gray-800">
                @if ($latestAwsData)
                    {{ Carbon\Carbon::parse($latestAwsData->created_at)->format('l, h:i A') }}
                @endif
            </span>
            @if ($latestAwsData)
                <a href="{{ route('sensors.show', $latestAwsData->sensor->id) }}">
                    <span class="text-primary">
                        {{ $latestAwsData->sensor->code }}
                    </span>
                </a>
            @endif
        </div>
    </div>
</div>
