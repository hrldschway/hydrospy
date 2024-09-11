<div>
    <div class="row mb-6 mt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body mx-auto">
                    <div class="d-flex justify-content-center align-items-center mb-2">
                        @if($rainLevel > 2)
                            <i class="fa-solid fa-triangle-exclamation text-{{ $color }} me-1"></i>
                        @endif
                        <span class="text-dark-75 fw-bold">Precipitation Level:</span>
                        <span class="text-{{ $color }} fw-bolder level ms-1">{{ $precipitationLevel }}mm</span>
                    </div>
                    <div class="box level-{{ $rainLevel }} border-muted">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 d-flex flex-column">
            <a href="#" class="card bg-body hoverable card-xl-stretch mb-6">
                <div class="card-body">
                    <img src="https://ucarecdn.com/49226c68-19c7-42f3-8efd-c93a5fed5501/" class="h-30px" alt="">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        23.7%                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Humidity     
                    </div>
                </div>
            </a>
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                   <img src="https://ucarecdn.com/3e295545-fbe1-4c27-807d-c5166b8a03b6/" class="h-30px" alt="">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        11%                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Soil Moisture     
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="row mb-6">
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <i class="fa-solid fa-temperature-low text-warning fs-2hx" style="height: 35.50px"></i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        23.7&deg;C                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Temperature     
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <i class="ki-duotone ki-send text-success fs-2hx">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        349&deg;                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Wind Direction     
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <i class="ki-duotone ki-drop text-primary fs-2hx">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        20.3mm               
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Rainfall Rate    
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row mb-6">
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <i class="fas fa-wind text-primary fs-2hx" style="height: 35.50px"></i>    
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        31.9                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Wind Speed     
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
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
                        30.9&deg;                  
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Heat Index    
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <i class="fas fa-fan text-danger fs-2hx" style="height: 35.50px"></i>
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        1013.5            
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Wind Pressure  
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="row mb-6">
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <img src="https://ucarecdn.com/5a5e3665-3719-40bb-a9d4-be95a3469910/" class="h-30px" alt="Lightning distance image.">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        2934         
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Pressure
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <img src="https://ucarecdn.com/81d0f5cb-e5c3-4522-ab26-aca4662f7026/" class="h-30px" alt="Lightning count image.">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        12           
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Lightning Count
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="#" class="card bg-body hoverable card-xl-stretch">
                <div class="card-body">
                    <img src="https://ucarecdn.com/3cd3da31-debe-4acf-b9d6-63906cb36382/" class="h-30px" alt="Lightning distance image.">
            
                    <div class="text-gray-900 fw-bold fs-2 mt-2">           
                        4km         
                    </div>
            
                    <div class="fw-semibold text-gray-400">
                    Lightning Distance
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="row mb-6">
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
    </div>
    <div class="row mb-6">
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
    </div>
</div>
