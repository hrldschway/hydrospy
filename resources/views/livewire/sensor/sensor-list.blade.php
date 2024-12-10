<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Sensors
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                @if(auth()->user()->hasAnyRole(['Super Admin']))
                    <button onclick="Livewire.dispatch('openModal', { component: 'sensor.sensor-form-modal' })"
                        class="btn btn-light-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        Add Sensor
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('sensor.sensor-datatable', key('sensors-datatable'))
    </div>
</div>
