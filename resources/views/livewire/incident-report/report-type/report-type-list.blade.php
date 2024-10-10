<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Report Types
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <button onclick="Livewire.dispatch('openModal', { component: 'incident-report.report-type.report-type-form-modal' })"
                    class="btn btn-light-primary">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    Add Report Type
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('incident-report.report-type.report-type-datatable', key('report-type-datatable'))
    </div>
</div>