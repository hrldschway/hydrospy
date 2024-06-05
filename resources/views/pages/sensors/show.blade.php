<x-default-layout>
    @section('title')
        Sensor Details
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensor.show', $sensor) }}
    @endsection
        
    <div class="card card-flush h-md-100 mb-8">
        <div class="card-header pt-7">
            <h3 class="card-title align-items-start flex-column">			
                <span class="card-label fw-bold text-gray-800">Sensor Details</span>
            </h3>
        </div>
        <div class="card-body pt-0">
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
                                Owner:
                            </td>    

                            <td>
                                {{ $sensor->owner }}
                            </td>
                        </tr>                              
                        <tr>                       
                            <td style="width: 25%">
                                Municipality:
                            </td>    

                            <td>
                                {{ $sensor->municipality }}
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
                                {{ $sensor->features }}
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
    </div>
    <div class="row">
        <div class="col-md-6">
            @switch($sensor->features)
                @case(App\Enums\FeaturesType::PACKAGE_1)
                    @include('pages.sensors.features.package-1')
                @break
                @case(App\Enums\FeaturesType::PACKAGE_2)
                    @include('pages.sensors.features.package-2')
                @break
                @case(App\Enums\FeaturesType::PACKAGE_3)
                    @include('pages.sensors.features.package-3')
                @break
            @endswitch
        </div>
        <div class="col-md-6">
            @include('pages.sensors.sensor-logs.index')
        </div>
    </div>
</x-default-layout>