<div>
    <div class="card card-flush h-md-100 mb-6">
        <div class="card-header pt-5">
            <ul class="nav nav-pills nav-pills-custom position-relative mb-4 gap-5" role="tablist">
                <li class="nav-item" role="presentation">
                    <a href="/sensors/{{ $sensor->id }}?tabDisplay={{ urldecode('statistics') }}" class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'statistics') active @endif">                   
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            STATISTICS
                        </span> 
                        
                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded"></span>
                    </a>
                </li>
        
                <li class="nav-item" role="presentation">
                    <a wire:click="changeTabDisplay('details')" class="nav-link btn btn-color-600 btn-active-color-primary d-flex justify-content-center px-0 w-100 border-0 h-100 @if ($tabDisplay == 'details') active @endif">                   
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            DETAILS
                        </span>
                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded"></span>
                    </a>
                </li>

                <li class="nav-item" role="presentation">
                    <a wire:click="changeTabDisplay('logs')" class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'logs') active @endif">                   
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            LOGS
                        </span> 
                        
                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded"></span>
                    </a>
                </li>
                <span class="position-absolute z-index-1 bottom-0 w-100 h-1px bg-gray-300 rounded"></span>
            </ul>
        </div>
        <div class="card-body pt-0">
            @switch($tabDisplay)
                @case('statistics')
                    @livewire('sensor.graphs', ['sensorId' => $sensor->id])
                    @break
                @case('details')
                    @livewire('sensor.details', ['sensorId' => $sensor->id])
                    @break
                @case('logs')
                    @livewire('sensor.logs', ['sensorId' => $sensor->id])
                    @break
            @endswitch
        </div>
    </div>
</div>
