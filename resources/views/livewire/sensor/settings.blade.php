<div>
    <div class="table-responsive">
        @if ($sensorSetting)

            <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                <tbody>
                    @if ($sensorSetting->water_level)
                        <tr>
                            <td style="width: 25%">
                                WATER LEVEL:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->water_level) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'water_level'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif

                    @if ($sensorSetting->wind_speed_kph)
                        <tr>
                            <td style="width: 25%">
                                WIND SPEED:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->wind_speed_kph) }} <span
                                    class="text-muted">kph</span>
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'wind_speed_kph'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->gust_kph)
                        <tr>
                            <td style="width: 25%">
                                GUST:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->gust_kph) }} <span class="text-muted">kph</span>
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'gust_kph'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->rainfall_mm)
                        <tr>
                            <td style="width: 25%">
                                RAINFALL:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->rainfall_mm) }} <span class="text-muted">mm</span>
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'rainfall_mm'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->soil_moisture)
                        <tr>
                            <td style="width: 25%">
                                SOIL MOISTURE:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->soil_moisture) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'soil_moisture'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->temperature)
                        <tr>
                            <td style="width: 25%">
                                TEMPERATURE:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->temperature) }} <span class="text-muted">°C</span>
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'temperature'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->humidity)
                        <tr>
                            <td style="width: 25%">
                                HUMIDITY:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->humidity) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'humidity'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->barometric_pressure)
                        <tr>
                            <td style="width: 25%">
                                BAROMETRIC PRESSURE:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->barometric_pressure) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'barometric_pressure'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->sea_level_pressure)
                        <tr>
                            <td style="width: 25%">
                                SEA LEVEL PRESSURE:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->sea_level_pressure) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'sea_level_pressure'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->vapor_pressure)
                        <tr>
                            <td style="width: 25%">
                                VAPOR PRESSURE:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->vapor_pressure) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'vapor_pressure'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->altitude)
                        <tr>
                            <td style="width: 25%">
                                Altitude:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->altitude) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'altitude'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->lightning_distance_km)
                        <tr>
                            <td style="width: 25%">
                                LIGHTNING DISTANCE:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->lightning_distance_km) }} <span
                                    class="text-muted">km</span>
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'lightning_distance_km'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->lightning_event_count)
                        <tr>
                            <td style="width: 25%">
                                LIGHTNING EVENT COUNT:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->lightning_event_count) }}
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'lightning_event_count'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @if ($sensorSetting->heat_index)
                        <tr>
                            <td style="width: 25%">
                                HEAT INDEX:
                            </td>

                            <td>
                                {{ formattedNumber($sensorSetting->heat_index) }} <span class="text-muted">°C</span>
                            </td>
                            <td class="text-end">
                                <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                    <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'heat_index'} })"
                                        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                        title="Update threshold" data-bs-toggle="tooltip">
                                        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        @else
            <div class="card">
                <div class="card-body">
                    <h1 class="h1 text-center">
                        Generate Sensor Settings First
                    </h1>
                </div>
            </div>
        @endif
    </div>
</div>
