<div wire:poll.60s="refresh">
    <div class="card card-flush h-md-100 mb-6">
        <div class="card-header pt-5">
            <ul class="nav nav-pills nav-pills-custom position-relative mb-4 gap-5" role="tablist">
                <li class="nav-item" role="presentation">
                    <a href="/sensors/{{ $sensor->id }}?tabDisplay={{ urldecode('statistics') }}"
                        class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'statistics') active @endif">
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            STATISTICS
                        </span>

                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded">
                        </span>
                    </a>
                </li>

                <li class="nav-item" role="presentation">
                    <a wire:click="changeTabDisplay('details')"
                        class="nav-link btn btn-color-600 btn-active-color-primary d-flex justify-content-center px-0 w-100 border-0 h-100 @if ($tabDisplay == 'details') active @endif">
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            DETAILS
                        </span>
                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded">
                        </span>
                    </a>
                </li>

                <li class="nav-item" role="presentation">
                    <a wire:click="changeTabDisplay('logs')"
                        class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'logs') active @endif">
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            LOGS
                        </span>

                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded">
                        </span>
                    </a>
                </li>

                <li class="nav-item" role="presentation">
                    <a href="/sensors/{{ $sensor->id }}?tabDisplay={{ urldecode('map') }}"
                        class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'map') active @endif">
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            MAP
                        </span>

                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded">
                        </span>
                    </a>
                </li>

                <li class="nav-item" role="presentation">
                    <a wire:click="changeTabDisplay('thresholds')"
                        class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'thresholds') active @endif">
                        <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                            THRESHOLD
                        </span>

                        <span class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded">
                        </span>
                    </a>
                </li>

                @if (auth()->user()->hasAnyRole(['Super Admin']))
                    <li class="nav-item" role="presentation">
                        <a wire:click="changeTabDisplay('configurations')"
                            class="nav-link btn bnt-color-gray-600 btn-active-color-primary d-flex justify-content-center w-100 border-0 h-100 px-0 @if ($tabDisplay == 'configurations') active @endif">
                            <span class="nav-text text-gray-600 fw-bold fs-6 mb-0">
                                CONFIGURATION
                            </span>

                            <span
                                class="bullet-custom position-absolute z-index-2 bottom-0 w-100 h-1px bg-primary rounded">
                            </span>
                        </a>
                    </li>
                @endif
            </ul>
            <div class="card-toolbar">
                @if ($sensorLog && $tabDisplay == 'statistics')
                    <span class="fs-4">
                        <span class="text-muted fw-bold fs-5">UPDATED AT:</span>
                        <span class="text-dark fw-bold text-uppercase">
                            {{ date('M j, Y h:i:s A', strtotime($sensorLog->created_at)) }}
                        </span>
                    </span>
                @endif
                @if ($sensorLog && $tabDisplay == 'logs')
                    <a wire:click="$dispatch('openModal', { component: 'sensor.sensor-logs-download-modal', arguments: { sensorId: {{ $sensor->id }}} })"
                        class="btn btn-sm btn-primary cursor-pointer">
                        Download
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            @switch($tabDisplay)
                @case('statistics')
                    @livewire('sensor.statistics.index', ['sensorId' => $sensor->id])
                @break

                @case('details')
                    @livewire('sensor.details', ['sensorId' => $sensor->id])
                @break

                @case('logs')
                    @livewire('sensor.logs', ['sensorId' => $sensor->id])
                @break

                @case('map')
                    @livewire('maps.one-pinned-map', ['modelId' => $sensor->id, 'modelType' => get_class($sensor)])
                @break

                @case('thresholds')
                    @livewire('sensor.settings', ['sensorId' => $sensor->id])
                @break

                @case('configurations')
                    @livewire('sensor.configurations', ['sensorId' => $sensor->id])
                @break
            @endswitch
        </div>
    </div>
    {{-- </div> --}}
