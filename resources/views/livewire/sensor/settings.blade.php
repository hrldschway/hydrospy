<div>
    <div class="table-responsive">
        <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
            <tbody>
                @foreach ($sensorSetting as $sensorSettingData)
                    <tr>
                        <td style="width: 25%">
                            {{ $sensorSettingData->label }}
                        </td>
                        <td>
                            {{ $sensorSettingData->value }}<span
                                class="text-muted">{{ $sensorSettingData->measurement }}</span>
                        </td>
                        <td class="text-end">
                            <div class="w-100 d-flex align-items-center justify-content-end pe-3">
                                <a wire:click="$dispatch('openModal', { component: 'sensor-setting.sensor-setting-form-modal', arguments: { sensorSettingId: {{ $sensorSettingId }}, column: '{{ $sensorSettingData->column }}'} })"
                                    class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
                                    title="Update threshold" data-bs-toggle="tooltip">
                                    <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
