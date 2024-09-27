<div id="{{ $modalId }}" class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($advisoryId)
                Update
            @else
                Create
            @endif
            Advisory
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
                            Title
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" id="code-input">
                                <i class="fas fa-barcode text-dark"></i>
                            </span>
                            <input wire:model="title" type="text" placeholder="Enter title"
                                class="form-control @if ($errors->has('title')) is-invalid @endif"
                                aria-label="Title" aria-describedby="code-input" />
                        </div>
                        @error('title')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>

                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Details ng Advisory
                        </label>

                        <div id="advisory_details_text_editor_toolbar" wire:ignore></div>
                        <div id="advisory_details_text_editor" wire:ignore></div>

                        @error('details')
                            <strong class="text-danger">
                                {{ $message }}
                            </strong>
                        @enderror
                    </div>

                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Publish Date
                        </label>
                        <div class="form-group">
                            <div class="input-group" id="date-input-picker" data-td-target-input="nearest"
                                data-td-target-toggle="nearest" @if ($errors->has('datePublished')) is-invalid @endif>
                                <input wire:model.blur="datePublished" id="date-input-picker_input" type="text"
                                    class="form-control" data-td-target="#date-input-picker" />
                                <span class="input-group-text" data-td-target="#date-input-picker"
                                    data-td-toggle="datetimepicker">
                                    <i class="ki-duotone ki-calendar fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                            </div>

                            @error('datePublished')
                                <strong class="text-danger">
                                    {{ $message }}
                                </strong>
                            @enderror
                        </div>
                    </div>

                    @livewire(
                        'components.select.select-province',
                        [
                            'selectedProvince' => $provinceId,
                            'dropdownParent' => $modalId,
                            'dispatchParent' => $this::class,
                            'rootClass' => 'col-lg-12 mb-5',
                            'validator' => ['required', 'exists:provinces,id'],
                        ],
                        key('select-province')
                    )
        
                    @livewire(
                        'components.select.select-municipality',
                        [
                            'provinceId' => $provinceId,
                            'selectedMunicipality' => $cityId,
                            'dropdownParent' => $modalId,
                            'dispatchParent' => $this::class,
                            'rootClass' => 'col-lg-12 mb-5',
                        ],
                        key('select-municipality')
                    )
        
                    @livewire(
                        'components.select.select-barangay',
                        [
                            'cityId' => $cityId,
                            'selectedBarangay' => $barangayId,
                            'dropdownParent' => $modalId,
                            'dispatchParent' => $this::class,
                            'rootClass' => 'col-lg-12 mb-5',
                        ],
                        key('select-barangay')
                    )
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
            const datepickerElement = $('#date-input-picker');
            const picker = new tempusDominus.TempusDominus(document.getElementById("date-input-picker"));
            const publishedDate = moment(@this.get('datePublished'), 'MM/DD/YYYY HH:mm').toDate();
            picker.dates.setValue(tempusDominus.DateTime.convert(publishedDate));
            picker.subscribe('hide.td', (e) => {
                const selectedDate = formatDateForMySQL(e.date);
                @this.set('datePublished', selectedDate);
            })

            renderDetailsEditor();
        });

        function formatDateForMySQL(dateString) {
            // Parse the input string into a JavaScript Date object
            const date = new Date(dateString);

            // Extract components
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');

            // Format the date string
            const formattedDate = `${month}/${day}/${year} ${hours}:${minutes}:${seconds}`;

            return formattedDate;

        }

        function renderDetailsEditor() {
            DecoupledEditor
                .create(document.querySelector('#advisory_details_text_editor'))
                .then(editor => {
                    const toolbarContainer = document.querySelector('#advisory_details_text_editor_toolbar');
                    toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                    editor.setData(@this.get('details') || '');
                    editor.model.document.on('change:data', () => @this.set('details', editor.getData()))
                })
                .catch(error => console.error(error));
        }
    </script>
@endscript
