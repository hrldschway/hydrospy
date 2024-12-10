<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Evacuation Centers
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <button onclick="Livewire.dispatch('openModal', { component: 'evacuation.evacuation-form-modal' })"
                    class="btn btn-light-primary">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    Add Evacuation Center
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('evacuation.evacuation-datatable', key('evacuations-datatable'))
    </div>
</div>
