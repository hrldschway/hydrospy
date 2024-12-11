<div>
    <div class="table-responsive">
        <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
            <tbody>                           
                <tr>                       
                    <td style="width: 25%">
                        Code:
                    </td>    

                    <td>
                        {{ $sensor->code }}
                    </td>
                </tr>                           
                <tr>                       
                    <td style="width: 25%">
                        Type:
                    </td>    

                    <td>
                        {{ $sensor->type }}
                    </td>
                </tr>                              
                <tr>                       
                    <td style="width: 25%">
                        End User:
                    </td>    

                    <td>
                        {{ $sensor->end_user }}
                    </td>
                </tr>                              
                <tr>                       
                    <td style="width: 25%">
                        Municipality:
                    </td>    

                    <td>
                        {{ $sensor->city->name }}
                    </td>
                </tr>                              
                <tr>                       
                    <td style="width: 25%">
                        Address:
                    </td>    

                    <td>
                        {{ $sensor->address }}
                    </td>
                </tr>                                  
                <tr>                       
                    <td style="width: 25%">
                        Date Installed:
                    </td>    

                    <td>
                        {{ date('F j, Y', strtotime($sensor->date_installed)) }}
                    </td>
                </tr>                              
                <tr>                       
                    <td style="width: 25%">
                        Warranty:
                    </td>    

                    <td>
                        {{ $sensor->warranty }}
                    </td>
                </tr>                              
                {{-- <tr>                       
                    <td style="width: 25%">
                        Features:
                    </td>    

                    <td>
                        <button onclick="Livewire.dispatch('openModal', { component: 'sensor.features', arguments: { sensorId: {{ $sensor->id }} }})">
                            <span data-kt-element="status" class="badge badge-primary text-uppercase cursor-pointer">
                                {{ $sensor->features }}
                            </span>
                        </button>
                    </td>
                </tr>      --}}
                @if($sensor->type == App\Enums\SensorTypeEnum::AUTOMATED_WEATHER_STATION)             
                    <tr>                       
                        <td style="width: 25%">
                            Pinned to Dashboard:
                        </td>    

                        <td>
                            @if(auth()->user()->pinned_sensor_id == $sensor->id)
                                <i wire:click="unpin({{ $sensor->id }})" class="ki-duotone ki-toggle-on text-success fs-2x cursor-pointer">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            @else
                                <i wire:click="pin({{ $sensor->id }})" class="ki-duotone ki-toggle-off fs-2x cursor-pointer">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            @endif
                        </td>
                    </tr>      
                @endif                   
                <tr>                       
                    <td style="width: 25%">
                        Latitude:
                    </td>    

                    <td>
                        @if($sensor->latitude != 0)
                            {{ $sensor->latitude }}
                        @endif
                    </td>
                </tr>                               
                <tr>                       
                    <td style="width: 25%">
                        Longitude:
                    </td>    

                    <td>
                        @if($sensor->longitude != 0)
                            {{ $sensor->longitude }}
                        @endif
                    </td>
                </tr>                  
            </tbody>
        </table>
    </div> 
</div>
