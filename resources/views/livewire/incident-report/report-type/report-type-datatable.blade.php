<div class="w-100 d-flex align-items-center justify-content-end pe-3">
    <a wire:click="$dispatch('openModal', { component: 'incident-report.report-type.report-type-form-modal', arguments: { reportTypeId: {{ $reportType->id }}} })" 
        class="app-engage-btn app-engage-btn-toggle-off text-hover-primary p-0"
        title="Update report type" data-bs-toggle="tooltip">			
        <i class="ki-duotone ki-notepad-edit fs-1 cursor-pointer">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>			
    </a>
</div>