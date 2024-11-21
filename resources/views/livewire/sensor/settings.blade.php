<div>
    <div class="table-responsive">
        <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
            <tbody>                      
                <tr>                       
                    <td style="width: 25%">
                        WATER LEVEL:
                    </td>  

                    <td>
                        @if ($sensorSetting->water_level)
                            {{ formattedNumber($sensorSetting->water_level) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        WIND SPEED:
                    </td>    

                    <td>
                        @if ($sensorSetting->wind_speed_kph)
                            {{ formattedNumber($sensorSetting->wind_speed_kph) }} <span class="text-muted">kph</span>
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        GUST:
                    </td>    

                    <td>
                        @if ($sensorSetting->gust_kph)
                            {{ formattedNumber($sensorSetting->gust_kph) }} <span class="text-muted">kph</span>
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        RAINFALL:
                    </td>     

                    <td>
                        @if ($sensorSetting->rainfall_mm)
                            {{ formattedNumber($sensorSetting->rainfall_mm) }} <span class="text-muted">mm</span>
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        SOIL MOISTURE:
                    </td>     

                    <td>
                        @if ($sensorSetting->soil_moisture)
                            {{ formattedNumber($sensorSetting->soil_moisture) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        TEMPERATURE:
                    </td>    

                    <td>
                        @if ($sensorSetting->temperature)
                            {{ formattedNumber($sensorSetting->temperature) }} <span class="text-muted">°C</span>
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        HUMIDITY:
                    </td>    

                    <td>
                        @if($sensorSetting->humidity)
                            {{ formattedNumber($sensorSetting->humidity) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        BAROMETRIC PRESSURE:
                    </td>    

                    <td>
                        @if($sensorSetting->barometric_pressure)
                            {{ formattedNumber($sensorSetting->barometric_pressure) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        SEA LEVEL PRESSURE:
                    </td>    

                    <td>
                        @if($sensorSetting->sea_level_pressure)
                            {{ formattedNumber($sensorSetting->sea_level_pressure) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        VAPOR PRESSURE:
                    </td>    

                    <td>
                        @if($sensorSetting->vapor_pressure)
                            {{ formattedNumber($sensorSetting->vapor_pressure) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        PRESSURE TREND:
                    </td>    

                    <td>
                        @if($sensorSetting->pressure_trend)
                            {{ formattedNumber($sensorSetting->pressure_trend) }}
                        @else
                            No data
                        @endif
                    </td>
                    <td class="text-end"> 
                        <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                            <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSetting->id }}, column: 'pressure_trend'} })"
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
                <tr>                       
                    <td style="width: 25%">
                        LIGHTNING DISTANCE:
                    </td>    

                    <td>
                        @if($sensorSetting->lightning_distance_km)
                            {{ formattedNumber($sensorSetting->lightning_distance_km) }} <span class="text-muted">km</span>
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        LIGHTNING EVENT COUNT:
                    </td>    

                    <td>
                        @if($sensorSetting->lightning_event_count)
                            {{ formattedNumber($sensorSetting->lightning_event_count) }}
                        @else
                            No data
                        @endif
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
                <tr>                       
                    <td style="width: 25%">
                        HEAT INDEX:
                    </td>    

                    <td>
                        @if($sensorSetting->heat_index)
                            {{ formattedNumber($sensorSetting->heat_index) }} <span class="text-muted">°C</span>
                        @else
                            No data
                        @endif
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
            </tbody>
        </table>
    </div>
</div>