<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            Attach Sensor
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
        <form method="POST" wire:submit.prevent="save" wire:keydown.enter="save">
            <div class="row">
                <div class="col-md-12">
                    <div wire:ignore class="form-group mb-5">
                        <select id="items" class="form-select form-select-lg form-select-solid">
                        </select>
                        @error('selectedItem')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>
                </div>
            </div>

            <!--begin::Actions-->
            <div class="text-end pt-5">
                <button type="reset" class="btn btn-light me-3" aria-label="Close"
                    wire:loading.attr="disabled">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span class="indicator-label" wire:loading.remove wire:target="save">Save</span>
                    <span class="indicator-progress" wire:loading wire:target="save">
                        Saving...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
            <!--end::Actions-->
        </form>
    </div>
</div>

@script
    <script>
        $(document).ready(function() {
            renderItemSelect();

            function renderItemSelect() {
                $('#items').select2({
                    multiple: true,
                    placeholder: 'Select sensors',
                    width: '100%',
                    ajax: {
                        url: "{{ route('sensors.select') }}",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1,
                                exceptAttachedFrom: @this.get('sensorGroupId'),
                                exceptAttachedFromModel: 'SensorGroup'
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

                $('#items').on('change', function(e) {
                    const selectedItems = $(this).val();
                    @this.set('selectedItems', selectedItems);
                });
            }
        });
    </script>
@endscript
