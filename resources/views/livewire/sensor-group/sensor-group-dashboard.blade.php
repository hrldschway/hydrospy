<div wire:poll.15s>
    <div class="row">
        <div class="col-md-3">
            <div class="card card-custom mb-6">
                <div class="card-body">
                    <div class="w-100 d-flex justify-content-center mb-1">
                        <span class="text-dark fw-bold">RECENTLY ACTIVE FEWS</span>
                    </div>
                    <div class="flood">
                        <div class="flood-level text-{{ $textColor6 }} bg-{{ $bgColor6 }}">
                            LEVEL 6
                        </div>
                        <div class="flood-level text-{{ $textColor5 }} bg-{{ $bgColor5 }}">
                            LEVEL 5
                        </div>
                        <div class="flood-level text-{{ $textColor4 }} bg-{{ $bgColor4 }}">
                            LEVEL 4
                        </div>
                        <div class="flood-level text-{{ $textColor3 }} bg-{{ $bgColor3 }}">
                            LEVEL 3
                        </div>
                        <div class="flood-level text-{{ $textColor2 }} bg-{{ $bgColor2 }}">
                            LEVEL 2
                        </div>
                        <div class="flood-level text-{{ $textColor1 }} bg-{{ $bgColor1}}">
                            LEVEL 1
                        </div>
                    </div>
                </div>
            </div>

            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <img src="https://ucarecdn.com/81d0f5cb-e5c3-4522-ab26-aca4662f7026/" class="h-30px" alt="Lightning count image.">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">  
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->lightning_count) }} 
                        @else
                            No data
                        @endif
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Lightning Count
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3 d-flex flex-column">
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <img src="https://ucarecdn.com/49226c68-19c7-42f3-8efd-c93a5fed5501/" class="h-30px" alt="">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">         
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->humidity) }}<span class="text-muted">%</span> 
                        @else
                            No data
                        @endif                    
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Humidity     
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <img src="https://ucarecdn.com/3e295545-fbe1-4c27-807d-c5166b8a03b6/" class="h-30px" alt="">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->soil_moisture) }}<span class="text-muted">%</span>
                        @else
                            No data
                        @endif                        
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Soil Moisture     
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <i class="ki-duotone ki-sun text-warning fs-2hx">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                        <span class="path5"></span>
                        <span class="path6"></span>
                        <span class="path7"></span>
                        <span class="path8"></span>
                        <span class="path9"></span>
                    </i>
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">
                        @if($recentlyActiveWeatherStation)
                            30.9<span class="text-muted">&deg;</span>
                        @else
                            No data
                        @endif                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Heat Index    
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <img src="https://ucarecdn.com/3cd3da31-debe-4acf-b9d6-63906cb36382/" class="h-30px" alt="Lightning distance image.">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">    
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->lightning_distance) }}<span class="text-muted">km</span>
                        @else
                            No data
                        @endif                    
                    </div>

                    <div class="fw-semibold text-gray-400">
                        Lightning Distance
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 d-flex flex-column">
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <i class="fa-solid fa-temperature-low text-warning fs-2hx" style="height: 30px"></i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">    
                        @if($recentlyActiveWeatherStation)
                            {{ formattedNumber($recentlyActiveWeatherStation->temperature) }}<span class="text-muted">&deg;C</span>  
                        @else
                            No data
                        @endif
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Temperature     
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <i class="ki-duotone ki-send text-success fs-2hx" style="height: 30px">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">  
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->wind_direction) }}<span class="text-muted">&deg;</span> 
                        @else
                            No data
                        @endif          
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Wind Direction     
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <i class="fas fa-fan text-danger fs-2hx" style="height: 35.50px"></i>
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber(1013.2) }}<span class="text-muted">mbar</span>   
                        @else
                            No data
                        @endif                              
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Wind Pressure  
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <i class="ki-duotone ki-drop text-primary fs-2hx" style="height: 30px">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">  
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->rainfall_rate) }}<span class="text-muted">%</span>   
                        @else
                            No data
                        @endif                             
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Rainfall Rate    
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <i class="fas fa-wind text-primary fs-2hx" style="height: 35.50px"></i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">
                        @if($recentlyActiveWeatherStation)         
                            {{ formattedNumber($recentlyActiveWeatherStation->wind_speed) }} 
                        @else
                            No data
                        @endif                              
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Wind Speed     
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <img src="https://ucarecdn.com/5a5e3665-3719-40bb-a9d4-be95a3469910/" class="h-30px" alt="Lightning distance image.">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2"> 
                        @if($recentlyActiveWeatherStation)         
                            {{ $recentlyActiveWeatherStation->pressure }}<span class="text-muted">Pa</span>  
                        @else
                            No data
                        @endif               
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                        Pressure
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
