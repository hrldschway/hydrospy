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
                    Rain Rate    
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
                    Gust     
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
