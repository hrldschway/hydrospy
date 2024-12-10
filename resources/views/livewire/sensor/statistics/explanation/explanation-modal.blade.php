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
                    standard for reporting rainfall, where 1mm equals 1 liter of water per 
                    square meter. Incremental Rainfall is calculated as the difference between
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
                            Wind Speed (kph)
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
        
            @default
                
        @endswitch
    </div>
</div>
