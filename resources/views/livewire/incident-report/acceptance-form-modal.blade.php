<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            Accept Incident Report
        </h3>
        <div class="card-toolbar">
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-danger">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1">
                    </span><span class="path2"></span>
                </i>
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" wire:submit.prevent="save">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Add Report Type
                        </label>
                    
                        <div class="input-group d-flex flex-nowrap" wire:ignore>
                            <select id="select-report-type" class="form-select">
                            </select>
                            <span wire:click="$dispatch('openModal', { component: 'incident-report.report-type.report-type-form-modal' })" 
                                class="input-group-text cursor-pointer">
                                <i class="ki-duotone ki-abstract-10 fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </span>
                        </div> 
                    
                        @error('selectedReportType')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="text-end pt-5">
                <button type="reset" class="btn btn-light me-3" aria-label="Close"
                    wire:loading.attr="disabled">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span class="indicator-label" wire:loading.remove wire:target="save">Submit</span>
                    <span class="indicator-progress" wire:loading wire:target="save">
                        Submitting...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

@script
    <script>
        $(document).ready(function() {
            renderReportTypesSelect();

            function renderReportTypesSelect() {
                $('#select-report-type').select2({
                    placeholder: 'Select report type',
                    width: "100%",
                    allowClear: true,
                    dropdownAutoWidth: true,
                    minimumResultsForSearch: 3,
                    ajax: {
                        url: "{{ route('incident-reports.getReportTypes') }}",
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1,
                                selected: @this.get('selectedReportType')
                            }

                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    }
                });

                $('#select-report-type').on('change', function(e) {
                    @this.set('selectedReportType', e.target.value);
                });

                let selected = $("<option selected='selected'></option>")
                    .val(@this.get('selectedReportType'))
                    .text(@this.get('selectedReportTypeLabel'));
                $("#select-report-type").append(selected).trigger('change');
            }
        });
    </script>
@endscript