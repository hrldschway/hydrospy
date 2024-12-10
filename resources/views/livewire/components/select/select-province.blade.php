<div class="form-group {{ $rootClass }}">
    <label class="required fw-semibold fs-6 mb-2">
        Province
    </label>

    <div class="input-group" wire:ignore>
        <select id="select-province" class="form-select">
        </select>
    </div>

    @error('selectedProvince')
        <strong class="text-danger">
            {{ $message }}
        </strong>
    @enderror
</div>

@script
    <script>
        $(document).ready(function() {
            renderProvinceSelect();

            function renderProvinceSelect() {
                $('#select-province').select2({
                    placeholder: 'Select province.',
                    width: "100%",
                    dropdownAutoWidth: true,
                    minimumResultsForSearch: 3,
                    dropdownParent: $('#' + @this.get('dropdownParent')),
                    ajax: {
                        url: "{{ route('public.provinces.index') }}",
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1,
                                selected: @this.get('selectedProvince')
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
                    },
                });

                $('#select-province').on('change', function(e) {
                    @this.set('selectedProvince', e.target.value);
                });

                let selected = $("<option selected='selected'></option>")
                    .val(@this.get('selectedProvince'))
                    .text(@this.get('selectedProvinceLabel'));
                $("#select-province").append(selected).trigger('change');
            }
        });
    </script>
@endscript
