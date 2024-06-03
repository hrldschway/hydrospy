<x-default-layout>
    @section('title')
        Sensors
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('sensor.index') }}
    @endsection

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-sensor-table-filter="search"
                        class="form-control form-control-solid w-250px ps-13" placeholder="Search sensor"
                        id="mySearchInput" />
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <button onclick="Livewire.dispatch('openModal', { component: 'sensor.sensor-form-modal' })"
                        class="btn btn-light-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        Add Sensor
                    </button>
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

        <!--begin::Card body-->
        <div class="card-body py-4">
            <!--begin::Table-->
            <div class="table-responsive">
                {{ $dataTable->table() }}
            </div>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            console.log('is this working');
            renderTypeSelect2();

            document.getElementById('mySearchInput').addEventListener('keyup', function() {
                window.LaravelDataTables['sensors-table'].search(this.value).draw();
            });
            document.addEventListener('livewire:init', function() {
                Livewire.on('success', function() {
                    $('#kt_modal_add_sensor').modal('hide');
                    window.LaravelDataTables['sensors-table'].ajax.reload();
                });
            });
            $('#kt_modal_add_sensor').on('hidden.bs.modal', function() {
                Livewire.dispatch('new_sensor');
            });

            $('#sensor-select2').on('change', function(e) {
                console.log('selected value: ', e.target.value);
            });

            function renderTypeSelect2() {
                $('#sensor-select2').select2({
                    placeholder: 'Select type',
                    width: "100%",
                    allowClear: true
                });
                console.log($('#sensor-select2'));

            }
        </script>
    @endpush
</x-default-layout>
