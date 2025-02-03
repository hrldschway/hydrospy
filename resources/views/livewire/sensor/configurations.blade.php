<div>
    @if ($weatherConfigurations->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                <thead>
                    <th class="text-uppercase fw-bold text-muted">
                        Name
                    </th>
                    <th class="text-uppercase fw-bold text-muted">
                        Displayed
                    </th>
                    <th class="text-uppercase fw-bold text-muted">
                        Order
                    </th>
                </thead>
                <tbody>  
                    @foreach ($weatherConfigurations as $weatherConfiguration)
                        <tr>
                            <td class="text-nowrap align-top">
                                {{ $weatherConfiguration->name }}  
                            </td>    
                            <td>
                                @if($weatherConfiguration->is_displayed)
                                    <i wire:click="uncheck({{ $weatherConfiguration->id }}, {{ $sensor->id }})" 
                                        class="ki-duotone ki-toggle-on text-success fs-2x cursor-pointer">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                @else
                                    <i wire:click="check({{ $weatherConfiguration->id }}, {{ $sensor->id }})" 
                                        class="ki-duotone ki-toggle-off fs-2x cursor-pointer">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                @endif 
                            </td>    
                            <td>
                                <div class="d-flex align-items-center">
                                    @if ($weatherConfiguration->order != 1)
                                        <i wire:click="moveUp({{ $weatherConfiguration->id }}, {{ $sensor->id }})" 
                                            class="ki-duotone ki-up fs-2x text-hover-primary cursor-pointer me-1 mt-1"></i>
                                    @else
                                        <i class="ki-duotone ki-up fs-2x text-hover-primary cursor-not-allowed ms-1 mt-1"></i>
                                    @endif
                                    @if ($weatherConfiguration->order != 15)
                                        <i wire:click="moveDown({{ $weatherConfiguration->id }}, {{ $sensor->id }})" 
                                            class="ki-duotone ki-down fs-2x text-hover-primary cursor-pointer ms-1 mb-1"></i>
                                    @else
                                        <i class="ki-duotone ki-down fs-2x text-hover-primary cursor-not-allowed me-1 mb-1"></i>
                                    @endif
                                </div>
                            </td>  
                        </tr>
                    @endforeach                
                </tbody>
            </table>
            <div class="d-flex justify-content-end">
                <button wire:click="default({{ $sensor->id }})" class="btn btn-sm btn-primary mt-5">Reset Configuration</button>
            </div>
        </div> 
    @else
        <button wire:click="generate({{ $sensor->id }})" class="btn btn-sm btn-primary">
            Generate Configurations
        </button>
    @endif
</div>
