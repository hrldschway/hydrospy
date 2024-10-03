<div wire:poll="refresh">
    <div class="dashboard">
        <a href="{{ route('sensorGroups.show', $sensorGroup->id) }}" class="position-absolute" style="top: 10px; right: 10px; z-index:999">
            <i class="ki-duotone ki-abstract-11 text-danger fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </a>
        @foreach ($sensorLogs as $sensorLog)
            @switch($sensorLog->sensor->type)
                @case(App\Enums\SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM)
                    <div class="flood">
                        <span class="flood-title">
                            {{ $sensorLog->sensor->code }}
                        </span>
                        @switch($sensorLog->water_level)
                            @case(1)
                                <div class="flood-container">
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-white bg-primary">
                                        LEVEL 1
                                    </div>
                                </div>
                                @break
                            @case(2)
                                <div class="flood-container">
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-white bg-primary">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-white bg-primary">
                                        LEVEL 1
                                    </div>
                                </div>
                                @break
                            @case(3)
                                <div class="flood-container">
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 1
                                    </div>
                                </div>
                                @break
                            @case(4)
                                <div class="flood-container">
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-white bg-warning">
                                        LEVEL 1
                                    </div>
                                </div>
                                @break
                            @case(5)
                                <div class="flood-container">
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 1
                                    </div>
                                </div>
                                @break
                            @case(6)
                                <div class="flood-container">
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-white bg-danger">
                                        LEVEL 1
                                    </div>
                                </div>
                                @break
                            @default
                                <div class="flood-container">
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 6
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 5
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 4
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 3
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 2
                                    </div>
                                    <div class="flood-container-level text-dark bg-secondary">
                                        LEVEL 1
                                    </div>
                                </div>       
                        @endswitch
                        {{-- <div class="flood-container">
                            <div class="flood-container-level text-dark bg-secondary">
                                LEVEL 6
                            </div>
                            <div class="flood-container-level text-dark bg-secondary">
                                LEVEL 5
                            </div>
                            <div class="flood-container-level text-dark bg-secondary">
                                LEVEL 4
                            </div>
                            <div class="flood-container-level text-dark bg-secondary">
                                LEVEL 3
                            </div>
                            <div class="flood-container-level text-dark bg-secondary">
                                LEVEL 2
                            </div>
                            <div class="flood-container-level text-white bg-primary">
                                LEVEL 1
                            </div>
                        </div> --}}
                    </div>
                    {{-- <div class="col-md-3">
                        <div class="card card-custom card-stretch mb-6">
                            <div class="card-body">
                                <div class="w-100 d-flex justify-content-center">
                                    <div class="d-flex flex-column mb-2">
                                        <span class="text-dark fw-bold">
                                            {{ $sensorLog->sensor->code }}
                                        </span>
                                    </div>
                                </div>
                                @switch($sensorLog->water_level)
                                    @case(1)
                                        <div class="flood">
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-white bg-primary">
                                                LEVEL 1
                                            </div>
                                        </div>
                                        @break
                                    @case(2)
                                        <div class="flood">
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-white bg-primary">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-white bg-primary">
                                                LEVEL 1
                                            </div>
                                        </div>
                                        @break
                                    @case(3)
                                        <div class="flood">
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 1
                                            </div>
                                        </div>
                                        @break
                                    @case(4)
                                        <div class="flood">
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-white bg-warning">
                                                LEVEL 1
                                            </div>
                                        </div>
                                        @break
                                    @case(5)
                                        <div class="flood">
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 1
                                            </div>
                                        </div>
                                        @break
                                    @case(6)
                                        <div class="flood">
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-white bg-danger">
                                                LEVEL 1
                                            </div>
                                        </div>
                                        @break
                                    @default
                                        <div class="flood">
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 6
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 5
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 4
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 3
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 2
                                            </div>
                                            <div class="flood-level text-dark bg-secondary">
                                                LEVEL 1
                                            </div>
                                        </div>       
                                @endswitch
                            </div>
                        </div>
                    </div> --}}
                    @break

                @case(App\Enums\SensorTypeEnum::AUTOMATED_WEATHER_STATION)
                    <div class="weather">
                        <span class="weather-title">
                            {{ $sensorLog->sensor->code }}
                        </span>
                        <div class="weather-stats">
                            <div class="weather-stats-item card">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->wind_direction_degrees != null)
                                                {{ formattedNumber($sensorLog->wind_direction_degrees) }}<span class="text-muted">%</span>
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
                                    Gust
                                </span>
                            </div>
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->soil_moisture != null)
                                                {{ formattedNumber($sensorLog->soil_moisture) }}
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->temperature != null)
                                                {{ formattedNumber($sensorLog->temperature) }}<span class="text-muted">&deg;C</span>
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->humidity != null)
                                                {{ formattedNumber($sensorLog->humidity) }}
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->barometric_pressure != null)
                                                {{ formattedNumber($sensorLog->barometric_pressure) }}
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->sea_level_pressure != null)
                                                {{ formattedNumber($sensorLog->sea_level_pressure) }}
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->vapor_pressure != null)
                                                {{ formattedNumber($sensorLog->vapor_pressure) }}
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->vapor_pressure != null)
                                                {{ formattedNumber($sensorLog->vapor_pressure) }}
                                            @else
                                                No data
                                            @endif
                                        </span>
                                    </div>
                                    <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/5d15c5df-cb1d-49af-b604-1ce9a000b625/" alt="">
                                </div>
                                <span class="weather-stats-item-label">
                                    Pressure Trend
                                </span>
                            </div>
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->lightning_distance_km != null)
                                                {{ formattedNumber($sensorLog->lightning_distance_km) }}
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
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            @if($sensorLog && $sensorLog->solar_radiation != null)
                                                {{ formattedNumber($sensorLog->solar_radiation) }}
                                            @else
                                                No data
                                            @endif
                                        </span>
                                    </div>
                                    <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/b35cdce1-f8a8-4a59-a5d2-84cce372f8b9/" alt="">
                                </div>
                                <span class="weather-stats-item-label">
                                    Solar Radiation
                                </span>
                            </div>
                            <div class="weather-stats-item">
                                <div class="weather-stats-item-details">
                                    <div class="weather-stats-item-details-title">
                                        <span class="weather-stats-item-details-title-main">
                                            0
                                        </span>
                                    </div>
                                    <img class="weather-stats-item-details-icon" src="https://ucarecdn.com/75bac159-fa7e-4998-8737-22cbdbf31ef8/" alt="">
                                </div>
                                <span class="weather-stats-item-label">
                                    Heat Index
                                </span>
                            </div>
                        </div>
                    </div>
                    @break
            @endswitch
        @endforeach
    </div>

    <style>
    .dashboard {
        width: 100vw;
        height: 100vh;
        display: flex;
        align-items: center;
        column-gap: 30px;
        padding: 30px;
        overflow-x: scroll !important;
    }
    
    .dashboard::-webkit-scrollbar {
        height: 0 !important;
    }
    
    .weather {
        min-width: calc(100vw - 60px);
        height: 100%;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px;
    }
    
    .weather-title {
        font-size: 20px;
        font-weight: 600;
        color: #2e2f2e;
        margin-bottom: 30px;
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
        line-height: 22px;
    }
    
    .weather-stats-item-details-title-main {
        font-size: 30px;
        font-weight: bold;
    }
    
    .weather-stats-item-details-title-sub {
        font-size: 15px;
        color: #777777;
    }
    
    .weather-stats-item-details-icon {
        width: 80px;
        height: 80px;
    }
    
    .weather-stats-item-label {
        font-size: 15px;
        color: #808080;
        font-weight: 600; 
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .flood {
        min-width: 400px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px;
    }
    
    .flood-title {
        font-size: 20px;
        font-weight: 600;
        color: #2e2f2e;
        margin-bottom: 30px;
    }
    
    .flood-container {
        width: 100%;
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
