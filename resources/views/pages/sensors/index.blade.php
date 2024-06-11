<x-default-layout>
    @section('title')
        Sensors
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensor.index') }}
    @endsection

    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-sensor-table-filter="search"
                        class="form-control form-control-solid w-250px ps-13" placeholder="Search sensor"
                        id="mySearchInput" />
                </div>
            </div>
            
            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <button onclick="Livewire.dispatch('openModal', { component: 'sensor.sensor-form-modal' })"
                        class="btn btn-light-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        Add Sensor
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body py-4">
            <div class="table-responsive">
                {{ $dataTable->table() }}
            </div>
        </div>
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            document.getElementById('mySearchInput').addEventListener('keyup', function() {
                window.LaravelDataTables['sensors-table'].search(this.value).draw();
            });
            document.addEventListener('sensor-saved', function() {
                window.LaravelDataTables['sensors-table'].ajax.reload();
            });
            $('#kt_modal_add_sensor').on('hidden.bs.modal', function() {
                Livewire.dispatch('new_sensor');
            });
        </script>
    @endpush
</x-default-layout>
