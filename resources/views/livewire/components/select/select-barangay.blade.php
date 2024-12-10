<div class="form-group {{ $rootClass }}">
    <label class="required fw-semibold fs-6 mb-2">
        Barangay
    </label>

    <div class="input-group" wire:ignore>
        <select id="select-barangay" class="form-select">
        </select>
    </div>

    @error('selectedBarangay')
        <strong class="text-danger">
            {{ $message }}
        </strong>
    @enderror
</div>

@script
    <script>
        $(document).ready(function() {
            renderBarangaySelect();

            $wire.on('rerender-select-barangay', () => {
                $('#select-barangay').val(null).trigger('change.select2');
                renderBarangaySelect();
            });

            function renderBarangaySelect() {
                $('#select-barangay').select2({
                    placeholder: 'Select barangay',
                    width: "100%",
                    allowClear: true,
                    dropdownAutoWidth: true,
                    minimumResultsForSearch: 3,
                    dropdownParent: $('#' + @this.get('dropdownParent')),
                    ajax: {
                        url: "{{ route('public.barangays.index') }}",
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1,
                                selected: @this.get('selectedBarangay'),
                                city: @this.get('cityId')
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

                $('#select-barangay').on('change', function(e) {
                    @this.set('selectedBarangay', e.target.value);
                });

                let selected = $("<option selected='selected'></option>")
                    .val(@this.get('selectedBarangay'))
                    .text(@this.get('selectedBarangayLabel'));
                $("#select-barangay").append(selected).trigger('change');
            }
        });
    </script>
@endscript
