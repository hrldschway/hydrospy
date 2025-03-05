<div wire:poll="refresh">
    @if($sensorLog)
        <div class="row mb-6">
            <div class="aws">
                <div class="aws-stats">
                    @foreach ($weatherConfigurations as $weatherConfiguration)
                        @switch($weatherConfiguration->name)
                            @case('Water Level')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->water_level != null)
                                                    {{ formattedNumber($sensorLog->water_level) }}<span class="text-muted"></span>
                                                @else
                                                    0
                                                @endif
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/3bd05d4a-df01-41b5-b272-56d48e78575a/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Water Level
                                    </span>
                                </div>
                                @break
                            @case('Rainfall')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->rainfall_mm != null)
                                                    {{ formattedNumber($sensorLog->rainfall_mm) }}<span class="text-muted">mm</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                {{ $sensorLog->rainfall_label }}
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/e37c8f9e-d56b-4a7f-ae5a-b3b3f7711cbc/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Rainfall
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Rainfall' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Precipitation')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->precipitation_rate_mm_per_hour != null)
                                                    {{ formattedNumber($sensorLog->precipitation_rate_mm_per_hour) }}<span class="text-muted">%</span>
                                                @else
                                                    0<span class="text-muted">%</span>
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/6a77366f-ffd0-4a4d-8da5-a95df94618d4/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Precipitation
                                    </span>
                                </div>
                                @break
                            @case('Wind Direction')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->wind_direction_degrees != null)
                                                    {{ formattedNumber($sensorLog->wind_direction_degrees) }}<span class="text-muted">&deg;</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                {{ $sensorLog->wind_direction_label }}
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/bcaa9f3c-6446-47e0-9cab-9b1ac402a2db/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Wind Direction
                                    </span>
                                </div>
                                @break
                            @case('Wind Speed')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->wind_speed_kph != null)
                                                    {{ formattedNumber($sensorLog->wind_speed_kph) }}<span class="text-muted">kph</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                {{ $sensorLog->wind_speed_label }}
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/5c555ad0-b003-4f49-8f49-c639193b3476/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Wind Speed
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Wind Speed' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Wind Gust')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->gust_kph != null)
                                                    {{ formattedNumber($sensorLog->gust_kph) }}<span class="text-muted">kph</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/5b82db0c-f272-4b23-9a06-bf74169f5f02/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Wind Gust
                                    </span>
                                </div>
                                @break
                            @case('Temperature')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->temperature != null)
                                                    {{ formattedNumber($sensorLog->temperature) }}<span class="text-muted">&deg;C</span>
                                                @elseif($dummySensorLog && $dummySensorLog->temperature != null)
                                                    {{ formattedNumber($dummySensorLog->temperature) }}<span class="text-muted">&deg;C</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/b8809796-f623-44ab-9a65-f3a83f6e3de5/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Temperature
                                    </span>
                                </div>
                                @break
                            @case('Humidity')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->humidity != null)
                                                    {{ formattedNumber($sensorLog->humidity) }}<span class="text-muted">%</span>
                                                @elseif($dummySensorLog && $dummySensorLog->humidity != null)
                                                    {{ formattedNumber($dummySensorLog->humidity) }}<span class="text-muted">%</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/d39f0e37-f77b-4310-816f-a9c62b6152f2/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Humidity
                                    </span>
                                </div>
                                @break
                            @case('Heat Index')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->heat_index != null)
                                                    {{ formattedNumber($sensorLog->heat_index) }}<span class="text-muted">&deg;C</span>
                                                @elseif($dummySensorLog && $dummySensorLog->heat_index != null)
                                                    {{ formattedNumber($dummySensorLog->heat_index) }}<span class="text-muted">&deg;C</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/75bac159-fa7e-4998-8737-22cbdbf31ef8/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Heat Index
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Heat Index' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Solar Radiation')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                {{ formattedNumber($solarRadiation) }}<span class="text-muted">W/m&sup2;</span>
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/b35cdce1-f8a8-4a59-a5d2-84cce372f8b9/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Solar Radiation
                                    </span>
                                </div>
                                @break
                            @case('Solar Irradiance')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                {{ formattedNumber($sensorLog->irradiance_wm2) }}<span class="text-muted">W/m&sup2;</span>
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/64f51c69-acb4-49dc-a789-d8893745f61f/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label cursor-pointer" title="Total Effective Irradiance" toggle="tooltip">
                                        Total Effective Irradiance
                                    </span>
                                </div>
                                @break
                            @case('UV Index')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->uv_index != null)
                                                    {{ formattedNumber($sensorLog->uv_index) }}<span class="text-muted">W/m&sup2;</span>
                                                @elseif($dummySensorLog && $dummySensorLog->uv_index != null)
                                                    {{ formattedNumber($dummySensorLog->uv_index) }}<span class="text-muted">W/m&sup2;</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/249e6b7c-7359-45aa-802b-c8c65df2b79c/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        UV Index
                                    </span>
                                </div>
                                @break
                            @case('Soil Moisture')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->soil_moisture != null)
                                                    {{ formattedNumber($sensorLog->soil_moisture) }}<span class="text-muted">%</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            @switch($sensorLog->soil_moisture)
                                                @case($sensorLog->soil_moisture >= 0 && $sensorLog->soil_moisture <= 25)
                                                    <span class="aws-stats-item-details-title-sub text-xsmall">
                                                        Critical - Needs Water
                                                    </span>
                                                    @break
                                                @case($sensorLog->soil_moisture >= 26 && $sensorLog->soil_moisture <= 40)
                                                    <span class="aws-stats-item-details-title-sub text-nowrap">
                                                        Monitor Closely
                                                    </span>
                                                    @break
                                                @case($sensorLog->soil_moisture >= 41 && $sensorLog->soil_moisture <= 80)
                                                    <span class="aws-stats-item-details-title-sub">
                                                        Healthy Zone
                                                    </span>
                                                    @break
                                                @case($sensorLog->soil_moisture >= 81 && $sensorLog->soil_moisture <= 100)
                                                    <span class="aws-stats-item-details-title-sub text-small">
                                                        Critical - Too Wet
                                                    </span>
                                                    @break
                                            @endswitch
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/da319abd-4cff-400c-bdef-640753e674f9/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Soil Moisture
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Soil Moisture' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Barometric Pressure')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->barometric_pressure != null)
                                                    {{ formattedNumber($sensorLog->barometric_pressure) }}<span class="text-muted">hPa</span>
                                                @elseif($dummySensorLog && $dummySensorLog->barometric_pressure != null)
                                                    {{ formattedNumber($dummySensorLog->barometric_pressure) }}<span class="text-muted">hPa</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            
                                            <span class="aws-stats-item-details-title-sub">
                                                @if ($sensorLog->barometric_pressure > 1020)
                                                    <span class="text-xxsmall">Fair Weather (Clear Skies)</span>
                                                @elseif ($sensorLog->barometric_pressure > 1010 && $sensorLog->barometric_pressure <= 1020)
                                                    <span class="text-xsmall">Mostly Clear or Mild</span>
                                                @elseif ($sensorLog->barometric_pressure > 1000 && $sensorLog->barometric_pressure <= 1010)
                                                    <span class="text-xsmall">Cloudy or Unsettled</span>
                                                @elseif ($sensorLog->barometric_pressure > 990 && $sensorLog->barometric_pressure <= 1000)
                                                    <span class="text-xxsmall">Rainy or Stormy Weather</span>
                                                @else
                                                    <span class="text-xsmall">Severe Storm Warning</span>
                                                @endif
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/9db71a54-1a47-43b5-ad9a-ad7877b5b410/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label text-medium">
                                            Barometric Pressure
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Barometric Pressure' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Sea Level Pressure')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->sea_level_pressure != null)
                                                    {{ formattedNumber($sensorLog->sea_level_pressure) }}<span class="text-muted">hPa</span>
                                                @elseif($dummySensorLog && $dummySensorLog->sea_level_pressure != null)
                                                    {{ formattedNumber($dummySensorLog->sea_level_pressure) }}<span class="text-muted">hPa</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/21a001c2-5f8a-4d86-8b43-2019c2929855/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Sea Level Pressure
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Sea Level Pressure' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Vapor Pressure')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->vapor_pressure != null)
                                                    {{ formattedNumber($sensorLog->vapor_pressure) }}<span class="text-muted">hPa</span>
                                                @elseif($dummySensorLog && $dummySensorLog->vapor_pressure != null)
                                                    {{ formattedNumber($dummySensorLog->vapor_pressure) }}<span class="text-muted">hPa</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/7f8352ee-4727-439c-87a1-891ee90bd86e/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Vapor Pressure
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Vapor Pressure' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                            @case('Lightning Distance')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->lightning_distance_km != null)
                                                    {{ formattedNumber($sensorLog->lightning_distance_km) }}<span class="text-muted">km</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/0d825905-d6ec-48ac-905d-2b8423f77446/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Lightning Distance
                                    </span>
                                </div>
                                @break
                            @case('Lightning Event Count')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->lightning_event_count != null)
                                                    {{ formattedNumber($sensorLog->lightning_event_count) }}
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                &nbsp;
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/b7e53c75-b24b-40c8-9ad7-4f53d3baf6dd/" alt="">
                                    </div>
                                    <span class="aws-stats-item-label">
                                        Lightning Event Count
                                    </span>
                                </div>
                                @break
                        @endswitch
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    {{-- <div class="row mb-6">
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $awsOne->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $awsTwo->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $awsThree->render() !!}
            </div>
        </div>
    </div> --}}
    {{-- <div class="row mb-6">
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $awsFour->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $awsFive->render() !!}
            </div>
        </div>
        <div class="col-md-4">
            <div style="width:100%;">
                {!! $awsSix->render() !!}
            </div>
        </div>
    </div> --}}
</div>
