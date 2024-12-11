<div class="form-group {{ $rootClass }}">
    <label class="required fw-semibold fs-6 mb-2">
        Municipality
    </label>

    <div class="input-group" wire:ignore>
        <select id="select-municipality" class="form-select">
        </select>
    </div>

    @error('selectedMunicipality')
        <strong class="text-danger">
            {{ $message }}
        </strong>
    @enderror
</div>

@script
    <script>
        $(document).ready(function() {
            renderMunicipalitySelect();

            $wire.on('rerender-select-city', () => {
                $('#select-municipality').val(null).trigger('change.select2');
                renderMunicipalitySelect();
            });

            function renderMunicipalitySelect() {
                $('#select-municipality').select2({
                    placeholder: 'Select municipality',
                    width: "100%",
                    dropdownAutoWidth: true,
                    minimumResultsForSearch: 3,
                    dropdownParent: $('#' + @this.get('dropdownParent')),
                    ajax: {
                        url: "{{ route('public.cities.index') }}",
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1,
                                selected: @this.get('selectedMunicipality'),
                                province: @this.get('provinceId')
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

                $('#select-municipality').on('change', function(e) {
                    @this.set('selectedMunicipality', e.target.value);
                });

                let selected = $("<option selected='selected'></option>")
                    .val(@this.get('selectedMunicipality'))
                    .text(@this.get('selectedMunicipalityLabel'));
                $("#select-municipality").append(selected).trigger('change');
            }
        });
    </script>
@endscript
