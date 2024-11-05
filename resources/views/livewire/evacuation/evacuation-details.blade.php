<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Evacuation Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'evacuation.evacuation-form-modal', arguments: { evacuationId: {{ $evacuation->id }}} })"
                    class="cursor-pointer">
                    <i class="ki-duotone ki-notepad-edit text-primary fs-2hx">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-rounded table-flush">
                    <tbody>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Name
                            </td>
                            <td>
                                {{ $evacuation->name }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Address
                            </td>
                            <td>
                                {{ $evacuation->address }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Latitude
                            </td>
                            <td>
                                {{ $evacuation->latitude }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Longitude
                            </td>
                            <td>
                                {{ $evacuation->longitude }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Location of Evacuation
                </h3>
            </div>
        </div>
        <div class="card-body">
            @livewire('maps.one-pinned-map', ['modelId' => $evacuation->id, 'modelType' => get_class($evacuation)])
        </div>
    </div>
</div>