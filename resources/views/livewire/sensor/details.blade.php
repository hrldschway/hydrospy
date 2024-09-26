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
                <tr>                       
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
                </tr>                      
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
