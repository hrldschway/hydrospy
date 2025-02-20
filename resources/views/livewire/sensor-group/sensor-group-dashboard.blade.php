<main wire:poll.5s="refresh">
    <div class="dashboard-title">
        <div class="d-flex align-items-center">
            <span class="menu-icon">
                <i class="ki-duotone ki-element-11 text-primary me-1 fs-4">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                </i>
            </span>
            <span class="fw-bold fs-5 mb-1">{{ $sensorGroup->name }} Dashboard</span>
        </div>
        <a href="{{ route('sensorGroups.show', $sensorGroup->id) }}">
            <i class="ki-duotone ki-abstract-11 text-danger fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </a>
    </div>
    <div class="slider" style="
        --width: 100vw;
        --height: 90vh;
        --quantity: 1.56;
        ">
        <div class="list">
            @foreach ($sensorsWithLatestLog as $key => $sensorLog)
                <div class="item" style="--position: {{ $key + 1 }}">
                    <div class="weather">
                        <span class="weather-title">
                            {{ $sensorLog->code }}
                        </span>
                        <span class="fs-6" style="margin-bottom: 30px">
                            <span class="text-muted">UPDATED AT:</span>
                            <span class="fw-bold text-uppercase">{{ date('M j, Y h:i:s A', strtotime($sensorLog->created_at)) }}</span>
                        </span>
                        <div class="weather-stats">
                            @php
                                $weatherConfigurations = App\Models\WeatherConfiguration::where('sensor_id', $sensorLog->sensor_id)->where('is_displayed', true)
                                    ->orderBy('order')->get();
                            @endphp
                            @foreach ($weatherConfigurations as $weatherConfiguration)
                                @switch($weatherConfiguration->name)
                                    @case('Water Level')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->water_level != null)
                                                            {{ formattedNumber($sensorLog->water_level) }}
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                    <span class="weather-stats-item-details-title-sub">
                                                        &nbsp;
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/3bd05d4a-df01-41b5-b272-56d48e78575a/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Water Level
                                            </span>
                                        </div>
                                        @break
                                    @case('Rainfall')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->rainfall_mm != null)
                                                            {{ formattedNumber($sensorLog->rainfall_mm) }}<span class="text-muted">mm</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                    <span class="weather-stats-item-details-title-sub">
                                                        {{ $sensorLog->rainfall_label }}
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/e37c8f9e-d56b-4a7f-ae5a-b3b3f7711cbc/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Rainfall
                                            </span>
                                        </div>
                                        @break
                                    @case('Precipitation')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->precipitation_rate_mm_per_hour != null)
                                                            {{ formattedNumber($sensorLog->precipitation_rate_mm_per_hour) }}<span class="text-muted">%</span>
                                                        @else
                                                            0<span class="text-muted">%</span>
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/6a77366f-ffd0-4a4d-8da5-a95df94618d4/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Precipitation
                                            </span>
                                        </div>
                                        @break
                                    @case('Wind Direction')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->wind_direction_degrees != null)
                                                            {{ formattedNumber($sensorLog->wind_direction_degrees) }}<span class="text-muted">&deg;</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                    <span class="weather-stats-item-details-title-sub">
                                                        {{ $sensorLog->wind_direction_label }}
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/bcaa9f3c-6446-47e0-9cab-9b1ac402a2db/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Wind Direction
                                            </span>
                                        </div>
                                        @break
                                    @case('Wind Speed')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->wind_speed_kph != null)
                                                            {{ formattedNumber($sensorLog->wind_speed_kph) }}<span class="text-muted">kph</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                    <span class="weather-stats-item-details-title-sub">
                                                        {{ $sensorLog->wind_speed_label }}
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/5c555ad0-b003-4f49-8f49-c639193b3476/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Wind Speed
                                            </span>
                                        </div>
                                        @break
                                    @case('Wind Gust')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->gust_kph != null)
                                                            {{ formattedNumber($sensorLog->gust_kph) }}<span class="text-muted">kph</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/5b82db0c-f272-4b23-9a06-bf74169f5f02/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Wind Gust
                                            </span>
                                        </div>
                                        @break
                                    @case('Temperature')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->temperature != null)
                                                            {{ formattedNumber($sensorLog->temperature) }}<span class="text-muted">&deg;C</span>
                                                        @elseif($dummySensorLog && $dummySensorLog->temperature != null)
                                                            {{ formattedNumber($dummySensorLog->temperature) }}<span class="text-muted">&deg;C</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/b8809796-f623-44ab-9a65-f3a83f6e3de5/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Temperature
                                            </span>
                                        </div>
                                        @break
                                    @case('Humidity')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->humidity != null)
                                                            {{ formattedNumber($sensorLog->humidity) }}<span class="text-muted">%</span>
                                                        @elseif($dummySensorLog && $dummySensorLog->humidity != null)
                                                            {{ formattedNumber($dummySensorLog->humidity) }}<span class="text-muted">%</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/d39f0e37-f77b-4310-816f-a9c62b6152f2/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Humidity
                                            </span>
                                        </div>
                                        @break
                                    @case('Heat Index')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->heat_index != null)
                                                            {{ formattedNumber($sensorLog->heat_index) }}<span class="text-muted">&deg;C</span>
                                                        @elseif($dummySensorLog && $dummySensorLog->heat_index != null)
                                                            {{ formattedNumber($dummySensorLog->heat_index) }}<span class="text-muted">&deg;C</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/75bac159-fa7e-4998-8737-22cbdbf31ef8/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Heat Index
                                            </span>
                                        </div>
                                        @break
                                    @case('UV Index')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->uv_index != null)
                                                            {{ formattedNumber($sensorLog->uv_index) }}<span class="text-muted">W/m&sup2;</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/249e6b7c-7359-45aa-802b-c8c65df2b79c/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                UV Index
                                            </span>
                                        </div>
                                        @break
                                    @case('Solar Radiation')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        {{ formattedNumber($solarRadiation) }}<span class="text-muted">W/m&sup2;</span>
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/b35cdce1-f8a8-4a59-a5d2-84cce372f8b9/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Solar Radiation
                                            </span>
                                        </div>
                                        @break
                                    @case('Solar Irradiance')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->irradiance_wm2 != null)
                                                            {{ formattedNumber($sensorLog->irradiance_wm2) }}<span class="text-muted">W/m&sup2;</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/64f51c69-acb4-49dc-a789-d8893745f61f/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Solar Irradiance
                                            </span>
                                        </div>
                                        @break
                                    @case('Soil Moisture')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->soil_moisture != null)
                                                            {{ formattedNumber($sensorLog->soil_moisture) }}<span class="text-muted">%</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/da319abd-4cff-400c-bdef-640753e674f9/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Soil Moisture
                                            </span>
                                        </div>
                                        @break
                                    @case('Barometric Pressure')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->barometric_pressure != null)
                                                            {{ formattedNumber($sensorLog->barometric_pressure) }}<span class="text-muted">hPa</span>
                                                        @elseif($dummySensorLog && $dummySensorLog->barometric_pressure != null)
                                                            {{ formattedNumber($dummySensorLog->barometric_pressure) }}<span class="text-muted">hPa</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/9db71a54-1a47-43b5-ad9a-ad7877b5b410/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Barometric Pressure
                                            </span>
                                        </div>
                                        @break
                                    @case('Sea Level Pressure')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->sea_level_pressure != null)
                                                            {{ formattedNumber($sensorLog->sea_level_pressure) }}<span class="text-muted">hPa</span>
                                                        @elseif($dummySensorLog && $dummySensorLog->sea_level_pressure != null)
                                                            {{ formattedNumber($dummySensorLog->sea_level_pressure) }}<span class="text-muted">hPa</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/21a001c2-5f8a-4d86-8b43-2019c2929855/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Sea Level Pressure
                                            </span>
                                        </div>
                                        @break
                                    @case('Vapor Pressure')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->vapor_pressure != null)
                                                            {{ formattedNumber($sensorLog->vapor_pressure) }}<span class="text-muted">hPa</span>
                                                        @elseif($dummySensorLog && $dummySensorLog->vapor_pressure != null)
                                                            {{ formattedNumber($dummySensorLog->vapor_pressure) }}<span class="text-muted">hPa</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/7f8352ee-4727-439c-87a1-891ee90bd86e/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Vapor Pressure
                                            </span>
                                        </div>
                                        @break
                                    @case('Lightning Distance')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->lightning_distance_km != null)
                                                            {{ formattedNumber($sensorLog->lightning_distance_km) }}<span class="text-muted">km</span>
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/0d825905-d6ec-48ac-905d-2b8423f77446/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Lightning Distance
                                            </span>
                                        </div>
                                        @break
                                    @case('Lightning Event Count')
                                        <div class="weather-stats-item">
                                            <div class="weather-stats-item-details">
                                                <div class="weather-stats-item-details-title">
                                                    <span class="weather-stats-item-details-title-main">
                                                        @if($sensorLog && $sensorLog->lightning_event_count != null)
                                                            {{ formattedNumber($sensorLog->lightning_event_count) }}
                                                        @else
                                                            No data
                                                        @endif
                                                    </span>
                                                </div>
                                                <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/b7e53c75-b24b-40c8-9ad7-4f53d3baf6dd/" alt="">
                                            </div>
                                            <span class="weather-stats-item-label">
                                                Lightning Event Count
                                            </span>
                                        </div>
                                        @break
                                @endswitch
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .dashboard-title {
            top: 0;
            left: 0;
            right: 0;
            padding: 10px;
            position: fixed;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .weather {
            min-width: 100vw;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
        }
        
        .weather-title {
            font-size: 20px;
            font-weight: 600;
            color: #2e2f2e;
        }
        
        .weather-stats {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            columns: 5 20%;
            gap: 15px;
        }
        
        .weather-stats-item {
            width: 19%;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            flex-direction: column;
            background-color: #fff;
            border-radius: 5px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            min-height: 155px;
        }
        
        .weather-stats-item-details {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .weather-stats-item-details-title {
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
            line-height: 24px;
        }
        
        .weather-stats-item-details-title-main {
            font-size: 25px;
            font-weight: bold;
        }
        
        .weather-stats-item-details-title-sub {
            font-size: 15px;
            color: #777777;
        }
        
        .weather-stats-item-details-icon {
            width: 50px;
            height: 50px;
        }
        
        .weather-stats-item-label {
            font-size: 15px;
            color: #808080;
            font-weight: 600; 
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        main{
            width: 100vw;
            margin: auto;
        }
        .slider{
            width: 100%;
            height: var(--height);
            overflow: hidden;
        }
        .slider .list{
            display: flex;
            width: 100%;
            min-width: calc(var(--width) * var(--quantity));
            position: relative;
        }
        .slider .list .item{
            width: var(--width);
            height: var(--height);
            position: absolute;
            left: 100%;
            animation: autoRun 30s linear infinite;
            animation-delay: calc( (23s / var(--quantity)) * (var(--position) - 1) - 20s)!important;
        }
        .slider .list .item .weather{
            width: 100%;
        }
        @keyframes autoRun{
            from{
                left: 100%;
            }to{
                left: calc(var(--width) * -1);
            }
        }
    </style>
</main>
