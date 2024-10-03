<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Sensor Groups
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <button onclick="Livewire.dispatch('openModal', { component: 'sensor-group.sensor-group-form-modal' })"
                    class="btn btn-light-primary">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    Add Sensor Group
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('sensor-group.sensor-group-datatable', key('sensor-groups-datatable'))
    </div>
</div>
