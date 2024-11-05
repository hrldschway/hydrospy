<div>
    <div class="card card-custom mb-4">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Agency Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'agency.agency-form-modal', arguments: { agencyId: {{ $agency->id }}} })"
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
                                Type
                            </td>
                            <td>
                                {{ $agency->type }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Name
                            </td>
                            <td>
                                {{ $agency->name }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle" style="width: 20%">
                                Address
                            </td>
                            <td>
                                {{ $agency->address }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>