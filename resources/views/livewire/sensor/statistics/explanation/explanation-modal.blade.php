<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            {{ $modalTitle }}
        </h3>
        <div class="card-toolbar">
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-danger">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1">
                    </span><span class="path2"></span>
                </i>
            </a>
        </div>
    </div>
    <div class="card-body">
        @switch($modalTitle)
            @case('Rainfall')
                <span class="fs-6">
                    The rain gauge uses a tipping bucket mechanism to measure rainfall.
                    Each "tip" of the bucket corresponds to 0.2794 mm of rainfall. The 
                    system counts the number of tips and calculates the total rainfall in 
                    millimeters. This calibration is based on the physical design of the Sensor
                    Weather Meter Kit. The output is measured in millimeters (mm), a global 
                    standard for reporting rainfall, where <span class="fw-bold">1mm equals 1 liter</span> 
                    of water per square meter. Incremental Rainfall is calculated as the difference between
                    the current and previous readings, ensuring accurate update.
                </span>
                @break

            @case('Soil Moisture')
                <div class="d-flex flex-column">
                    <span class="fs-4 fw-bolder mb-2">
                        Recommended Soil Moisture Alarm Level
                    </span>
                    <span class="fs-6 mb-2">
                        Here's a general guide based on the percentage scale from 0% - 100%:
                    </span>

                    <div class="d-flex flex-column">
                        <span class="fs-5 fw-bold">
                            1. Dry/Low Alarm (Critical - Needs Water)
                        </span>
                        <div class="d-flex flex-column ps-5">
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                    Range: 0% - 25% (Severe)
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                    Why: Soil is too dry. Plants risk wilting or dying due to water deficiency.
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                    Action: Trigger 
                                    <span class="fw-bold">Irrigation ON</span>, 
                                    <span class="fw-bold">Warning Alarm</span>, or 
                                    <span class="fw-bold">Notification</span>.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column">
                        <span class="fs-5 fw-bold">
                            2. Moderate/Warning Level (Monitor Closely)
                        </span>
                        <div class="d-flex flex-column ps-5">
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                     Range: 26% - 40% (Alert)
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6" style="line-height: 17px">
                                    Why: Soil moisture is low but still within tolerance for some plants.
                                    This could signal the need for watering soon.
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                    Action: 
                                    <span class="fw-bold">Alert Notification</span> and 
                                    <span class="fw-bold">Pre-Watering Reminder.</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column">
                        <span class="fs-5 fw-bold">
                            3. Optimal Range (Healthy Zone)
                        </span>
                        <div class="d-flex flex-column ps-5">
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                     Range: 41% - 80% (Alert)
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6" style="line-height: 17px">
                                    Why: This is the ideal range for most crops and plants. 
                                    No action is required unless the system is set to maintain
                                    a specific moisture level.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column">
                        <span class="fs-5 fw-bold">
                            4. High/Over-Watered Alarm (Critical - Too Wet)
                        </span>
                        <div class="d-flex flex-column ps-5">
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                     Range: 81% - 100% (Alert)
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6" style="line-height: 17px">
                                    Why: Soil is over-saturated. This can cause root rot, fungal growth,
                                    and nutrient leaching.
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-1">
                                <span class="fs-6 fw-bolder me-3">&middot;</span>
                                <span class="fs-6">
                                    Action: 
                                    <span class="fw-bold">Turn OFF Irrigation System</span> or 
                                    <span class="fw-bold">Send Alert Notification</span>.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @break

            @case('Wind Speed')
                <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                    <thead>
                        <th class=" fw-bold text-muted">
                            <span class="text-uppercase">Wind Speed</span> (kph)
                        </th>
                        <th class="text-uppercase fw-bold text-muted">
                            Category
                        </th>
                    </thead>
                    <tbody>  
                        <tr>
                            <td>
                                Less than 1
                            </td>
                            <td>
                                Calm
                            </td>
                        </tr>  
                        <tr>
                            <td>
                                Less than or equal to 5
                            </td>
                            <td>
                                Light Air
                            </td>
                        </tr>  
                        <tr>
                            <td>
                                Less than or equal to 11
                            </td>
                            <td>
                                Light Breeze
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Less than or equal to 19
                            </td>
                            <td>
                                Gentle Breeze
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Less than or equal to 28
                            </td>
                            <td>
                                Moderate Breeze
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Less than or equal to 38
                            </td>
                            <td>
                                Fresh Breeze
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Less than or equal to 49
                            </td>
                            <td>
                                Strong Breeze
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Less than or equal to 61
                            </td>
                            <td>
                                Near Gale
                            </td>
                        </tr>      
                        <tr>
                            <td>
                                Less than or equal to 74
                            </td>
                            <td>
                                Gale
                            </td>
                        </tr>       
                        <tr>
                            <td>
                                Less than or equal to 88
                            </td>
                            <td>
                                Severe Gale
                            </td>
                        </tr>       
                        <tr>
                            <td>
                                Less than or equal to 102
                            </td>
                            <td>
                                Storm
                            </td>
                        </tr>      
                        <tr>
                            <td>
                                Less than or equal to 117
                            </td>
                            <td>
                                Violent Storm
                            </td>
                        </tr>      
                        <tr>
                            <td>
                                Greater than 117
                            </td>
                            <td>
                                Hurricane Force
                            </td>
                        </tr>             
                    </tbody>
                </table>
                @break

            @case('Barometric Pressure')
                <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                    <thead>
                        <th class="fw-bold text-muted">
                            <span class="text-uppercase">Barometric Pressure</span> (hPa)
                        </th>
                        <th class="text-uppercase fw-bold text-muted">
                            Category
                        </th>
                    </thead>
                    <tbody>  
                        <tr>
                            <td>
                                Greater than 1020
                            </td>
                            <td>
                                Fair Weather (Clear Skies)
                            </td>
                        </tr>  
                        <tr>
                            <td>
                                Greater than 1010 and Less than or equal 1020
                            </td>
                            <td>
                                Mostly Clear or Mild
                            </td>
                        </tr>  
                        <tr>
                            <td>
                                Greater than 1000 and less than or equal 1010
                            </td>
                            <td>
                                Cloudy or Unsettled
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Greater than 990 and less than or equal 1000
                            </td>
                            <td>
                                Rainy or Stormy Weather
                            </td>
                        </tr>     
                        <tr>
                            <td>
                                Less than 990
                            </td>
                            <td>
                                Severe Storm Warning
                            </td>
                        </tr>            
                    </tbody>
                </table>
                @break

            @case('Sea Level Pressure')
                <div class="d-flex flex-column">
                    <span class="fs-6 mb-5">
                        <span class="fw-bold">Sea Level Pressure (SLP)</span> is the atmospheric pressure
                        adjusted to sea level, regardless of altitude. Since atmospheric pressure decreases
                        with height, measuring pressure at different elevations can cause inconsistent readings.
                        SLP standardizes these readings by calculating what the pressure <i>would be</i>
                        if the location were at sea level.
                    </span>
                    <span class="fs-4 fw-bold mb-2">Why it's important:</span>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            Used in weather forecasting to compare pressure readings across different locations.
                        </span>
                    </div>
                    <div class="d-flex align-items-start mb-5">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            Helps detect weather systems like storms and high-pressure area.
                        </span>
                    </div>
                    <span class="fs-4 fw-bold mb-2">Formula Used: </span>
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ucarecdn.com/d102724c-0a82-4612-a2ee-eec7e5b38eb0/" alt="" style="width: 40%">
                    </div>

                    <div class="d-flex flex-column">
                        <span class="fs-6 fw-bold">
                            Standard Use:
                        </span>
                        <div class="ms-3">
                            This is the standard barometric pressure correction used in meteorology, based on the International
                            Standard Atmosphere (ISA) model.
                        </div>
                    </div>
                </div>
                @break

            @case('Vapor Pressure')
                <div class="d-flex flex-column">
                    <span class="fs-6 mb-5">
                        <span class="fw-bold">Vapor Pressure</span> is the pressure exerted by water vapor
                        in the air. It indicates how much moisture is present in the air at a given temperature.
                    </span>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            <span class="fw-bold">Saturation Vapor Pressure:</span> The maximum amount of water
                            vapor the air can hold before condensation occurs (when the air is saturated).
                        </span>
                    </div>
                    <div class="d-flex align-items-start mb-5">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            <span class="fw-bold">Actual Vapor Pressure:</span> The actual amount of moisture in
                            the air, calculated using relative humidity.
                        </span>
                    </div>
                    <span class="fs-4 fw-bold mb-2">Why it's important:</span>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            Helps determine dew point and predict rain or fog formation.
                        </span>
                    </div>
                    <div class="d-flex align-items-start mb-5">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            Used in humidity and weather-related calculations.
                        </span>
                    </div>
                    <span class="fs-4 fw-bold mb-2">Formula Used: </span>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">1.</span>
                        <span class="fs-6">
                            Saturation Vapor Pressure (SVP):
                        </span>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ucarecdn.com/3d0e3204-bc0a-47f2-8348-53b24e56f947/" alt="" style="width: 40%">
                    </div>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">2.</span>
                        <span class="fs-6">
                            Vapor Pressure:
                        </span>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ucarecdn.com/3e6d1f34-8966-49df-9aae-335eb62bfa28/" alt="" style="height: 50px">
                    </div>

                    <div class="d-flex flex-column">
                        <span class="fs-6 fw-bold">
                            Standard Use:
                        </span>
                        <div class="ms-3">
                            This formula follows the Magnus-Tetens approximation, widely used in weather station designs.
                        </div>
                    </div>
                </div>
                @break

            @case('Heat Index')
                <div class="d-flex flex-column">
                    <span class="fs-6 mb-5">
                        The <span class="fw-bold">Heat Index</span> is the "feels-like" temperature, combining air temperature
                        and relative humidity. When humidity is high, sweat doesn't evaporate efficiently, making it feel hotter
                        than the actual air temperature. The heat index accounts for this extra perceived heat.
                    </span>
                    <span class="fs-4 fw-bold mb-2">Why it's important:</span>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            Used in weather reports to alert people about heat-related risks.
                        </span>
                    </div>
                    <div class="d-flex align-items-start mb-5">
                        <span class="fs-6 fw-bolder me-3">&middot;</span>
                        <span class="fs-6">
                            Helps prevent heat-related illnesses like heatstroke and dehydration.
                        </span>
                    </div>
                    <span class="fs-4 fw-bold mb-2">Formula Used: </span>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">1.</span>
                        <span class="fs-6">
                            Convert temperature to Fahrenheit:
                        </span>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ucarecdn.com/9b8b19eb-8abb-46b6-95fb-c7136852d0f0/" alt="" style="width: 40%">
                    </div>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">2.</span>
                        <span class="fs-6">
                            Use the Heat Index Formula:
                        </span>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ucarecdn.com/de819a1d-abcc-4356-a12c-6f51ab78c738/" alt="" style="width: 40%">
                    </div>
                    <div class="d-flex align-items-start mb-1">
                        <span class="fs-6 fw-bolder me-3">2.</span>
                        <span class="fs-6">
                            Convert back to Celcius:
                        </span>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ucarecdn.com/a0e25d61-bbb5-44bb-b260-3552404b5dcf/" alt="" style="height: 50px">
                    </div>

                    <div class="d-flex flex-column">
                        <span class="fs-6 fw-bold">
                            Standard Use:
                        </span>
                        <div class="ms-3">
                            This is the official Heat Index equation from the US National Weather Service (NWS).
                        </div>
                    </div>
                </div>
                @break
        
            @default
                
        @endswitch
    </div>
</div>
