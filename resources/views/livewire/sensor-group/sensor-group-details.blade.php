<div class="card card-custom mb-4">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Sensor Group Details
            </h3>
        </div>
    </div>

    <div class="card-body">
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