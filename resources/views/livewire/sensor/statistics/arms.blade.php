<div wire:poll="refresh">
    @if($sensorLog)
        <div class="row mb-6">
            <div class="aws">
                <div class="aws-stats">
                    @foreach ($weatherConfigurations as $weatherConfiguration)
                        @switch($weatherConfiguration->name)
                            @case('Rainfall')
                                <div class="aws-stats-item">
                                    <div class="aws-stats-item-details">
                                        <div class="aws-stats-item-details-title">
                                            <span class="aws-stats-item-details-title-main">
                                                @if($sensorLog && $sensorLog->rainfall_mm != null)
                                                    {{ formattedNumber($sensorLog->rainfall_mm) }}<span class="text-muted">mm</span>
                                                @else
                                                    No data
                                                @endif
                                            </span>
                                            <span class="aws-stats-item-details-title-sub">
                                                {{ $sensorLog->rainfall_label }}
                                            </span>
                                        </div>
                                        <img class="aws-stats-item-details-icon" src="https://ucarecdn.com/e37c8f9e-d56b-4a7f-ae5a-b3b3f7711cbc/" alt="">
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <span class="aws-stats-item-label">
                                            Rainfall
                                        </span>
                                        <i wire:click="$dispatch('openModal', { component: 'sensor.statistics.explanation.explanation-modal', arguments: { title: 'Rainfall' } })" class="ki-duotone ki-information-4 fs-2 cursor-pointer">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </div>
                                </div>
                                @break
                        @endswitch
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
