<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sensor Group Details
                </h3>
            </div>
            <div class="card-toolbar">
                @if($sensorGroup->sensors->isNotEmpty())
                    <a href="{{ route('sensorGroups.dashboard', $sensorGroup->id) }}" class="btn btn-light-primary btn-sm me-2">
                        <i class="ki-duotone ki-chart-simple-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                            <span class="path4"></span>
                        </i>
                        VIEW DASHBOARD
                    </a>
                @endif
                <span wire:click="$dispatch('openModal', { component: 'sensor-group.sensor-group-form-modal', arguments: { sensorGroupId: {{ $sensorGroup->id }}} })"
                    class="cursor-pointer">
                    <i class="ki-duotone ki-notepad-edit text-primary fs-2hx">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="table-responsive">
                <table class="table table-rounded table-flush">
                    <tbody>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Name
                            </td>
                            <td>
                                {{ $sensorGroup->name }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Address
                            </td>
                            <td>
                                {{ $sensorGroup->address }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sensors
                </h3>
            </div>
    
            <div class="card-toolbar">
                <button wire:click="$dispatch('openModal', { component: 'sensor-group.sensor-group-attach-sensor', arguments: { sensorGroupId: {{ $sensorGroup->id }}} })"
                    class="btn btn-sm text-center btn-primary" type="button">
                    Attach Sensor
                </button>
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                    <thead>
                        <th class="text-uppercase fw-bold text-muted">
                            Code
                        </th>
                        <th class="text-uppercase fw-bold text-muted">
                        </th>
                    </thead>
                    <tbody>  
                        @foreach ($sensors as $sensor)
                            <tr>
                                <td>
                                    <a href="{{ route('sensors.show', $sensor->id) }}" class="text-dark-75 text-hover-primary">
                                        {{ $sensor->code }}
                                    </a>
                                </td>  
                                <td class="text-end">
                                    <span wire:click="detach({{ $sensor->id }})" class="cursor-pointer"
                                        title="Remove sensor" data-bs-toggle="tooltip">
                                        {!! getIcon('abstract-11', 'text-hover-danger fs-3', '', 'i') !!}
                                    </span>
                                </td>    
                            </tr>
                        @endforeach                
                    </tbody>
                </table>
            </div>
    
            @if ($sensors->isEmpty())
                <div class="d-flex flex-column justify-content-center gap-5">
                    <span class="text-center">
                        <i class="fa-duotone fa-solid fa-user fs-5x"></i>
                    </span>
                    <div class="text-center">
                        <h4 class="lead">
                            No Sensor Associated with this Sensor Group
                        </h4>
                    </div>
                </div>
            @endif
    
            @if (method_exists($sensors, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $sensors->links() }}
                </div>
            @endif
        </div>
    </div>  
    <div class="col-md-12">
        <div class="card card-custom">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Map
                    </h3>
                </div>
            </div>
            <div class="card-body">
                @livewire('maps.multi-pinned-map', 
                    [
                        'sensorGroupId' => $sensorGroup->id, 
                        'isDisplaySensors' => true, 
                        'isDisplayIncidentReports' => false
                    ]
                )
            </div>
        </div>
    </div>  
</div>
