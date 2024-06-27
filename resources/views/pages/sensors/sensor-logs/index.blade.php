<div class="card mb-6">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Sensor Logs
        </div>
    </div>
    <div class="card-body pt-0">
        <div class="table-responsive">
            {{ $dataTable->table() }}
        </div>
    </div>
</div>

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush