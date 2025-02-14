<div wire:poll="refresh">
    <div class="d-flex flex-column justify-content-between h-100">
        <div class="d-flex align-items-center mb-3">
            @if ($latestAwsData)
                @switch($latestAwsData->barometric_pressure)
                    @case($latestAwsData->barometric_pressure > 1020)
                        <img src="https://ucarecdn.com/0554c6cd-3073-434c-aa4a-c49fcce631ab/" class="me-3" alt=""
                            style="height: 57px">
                    @break

                    @case($latestAwsData->barometric_pressure > 1010 && $latestAwsData->barometric_pressure <= 1020)
                        <img src="https://ucarecdn.com/beb2b771-1d3c-4bf8-b928-108bae8de8ff/" class="me-3" alt=""
                            style="height: 57px">
                    @break

                    @case($latestAwsData->barometric_pressure > 1000 && $latestAwsData->barometric_pressure <= 1010)
                        <img src="https://ucarecdn.com/a9169ff8-2b1d-46c3-a9d6-ac7e4bfa76fa/" class="me-3" alt=""
                            style="height: 57px">
                    @break

                    @case($latestAwsData->barometric_pressure > 990 && $latestAwsData->barometric_pressure <= 1000)
                        <img src="https://ucarecdn.com/b0bf9697-4775-47be-becd-23ff42af64e9/" class="me-3" alt=""
                            style="height: 57px">
                    @break

                    @case($latestAwsData->barometric_pressure < 990)
                        <img src="https://ucarecdn.com/52f1e2cb-e0b7-43c6-8550-b2cf269d9835/" class="me-3" alt=""
                            style="height: 57px">
                    @break
                @endswitch
            @endif
            <div class="text-gray-900 fw-bolder fs-2x mb-1">
                @if ($latestAwsData && $latestAwsData->temperature != null)
                    {{ formattedNumber($latestAwsData->temperature) }}<span class="text-gray-500">°C</span>
                @elseif ($latestDummyAwsData && $latestDummyAwsData->temperature != null)
                    {{ formattedNumber($latestDummyAwsData->temperature) }}<span class="text-gray-500">°C</span>
                @else
                    No Data
                @endif
            </div>
        </div>

        <div class="d-flex flex-column">
            <div class="d-flex align-items-center mb-1">
                <span class="text-gray-500">Precipitation:&nbsp;</span>
                <span class="text-gray-800">
                    @if ($latestAwsData && $latestAwsData->precipitation_rate_mm_per_hour != null)
                        {{ formattedNumber($latestAwsData->precipitation_rate_mm_per_hour) }}<span
                            class="text-gray-500">%</span>
                    @elseif ($latestDummyAwsData && $latestDummyAwsData->precipitation_rate_mm_per_hour != null)
                        {{ formattedNumber($latestDummyAwsData->precipitation_rate_mm_per_hour) }}<span
                            class="text-gray-500">%</span>
                    @else
                        No data
                    @endif
                </span>
            </div>
            <div class="d-flex align-items-center mb-1">
                <span class="text-gray-500">Humidity:&nbsp;</span>
                <span class="text-gray-800">
                    @if ($latestAwsData && $latestAwsData->humidity != null)
                        {{ formattedNumber($latestAwsData->humidity) }}<span class="text-gray-500">%</span>
                    @elseif ($latestDummyAwsData && $latestDummyAwsData->humidity != null)
                        {{ formattedNumber($latestDummyAwsData->humidity) }}<span class="text-gray-500">%</span>
                    @else
                        No data
                    @endif
                </span>
            </div>
            <div class="d-flex align-items-center mb-1">
                <span class="text-gray-500">Wind Speed:&nbsp;</span>
                <span class="text-gray-800">
                    @if ($latestAwsData)
                        {{ formattedNumber($latestAwsData->wind_speed_kph) }}<span class="text-gray-500">kph</span>
                    @else
                        No data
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
