<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">
            @if ($course->id)
                Update
            @else
                Create
            @endif
            Course
        </h3>
        <div class="card-toolbar">
            <a wire:click="$dispatch('closeModal')" class="btn btn-icon btn-sm btn-active-color-danger">
                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1"></span><span class="path2"></span></i>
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
                            <input wire:model="title" type="text" placeholder="Enter title"
                                class="form-control @if ($errors->has('title')) is-invalid @endif"
                                aria-label="Title" />
                        </div>
                        @error('title')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Description
                        </label>
                        <div class="input-group">
                            <textarea wire:model.blur="description" placeholder="Enter description" rows="7"
                                class="form-control @if ($errors->has('description')) is-invalid @endif" aria-label="With textarea"></textarea>
                        </div>
                        @error('description')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Category
                        </label>
                        <div class="input-group" wire:ignore>
                            <select id="select-category" class="form-select @if ($errors->has('category_id')) is-invalid @endif">
                                <option value="">Select a category</option>
                            </select>
                        </div>
                        @error('category_id')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                    <div class="form-group mb-5">
                        <label class="required fw-semibold fs-6 mb-2">
                            Level
                        </label>
                        <div class="input-group">
                            <select wire:model="level" class="form-control @if ($errors->has('level')) is-invalid @endif" id="level-select">
                                <option value="">Select a level</option>
                                @foreach($courseLevels as $level)
                                    <option value="{{ $level }}">{{ ucfirst(strtolower($level)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('level')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="text-end pt-5">
                <button type="reset" class="btn btn-light me-3" aria-label="Close" wire:loading.attr="disabled">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <span class="indicator-label" wire:loading.remove wire:target="save">Save</span>
                    <span class="indicator-progress" wire:loading wire:target="save">
                        Saving...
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
        renderCategorySelect();

            function renderCategorySelect() {
                $('#select-category').select2({
                    placeholder: 'Select category', 
                    width: "100%",
                    allowClear: true,
                    dropdownAutoWidth: true,
                    minimumResultsForSearch: 3,
                    ajax: {
                        url: "{{ route('trainings.getCategories') }}",
                        data: function(params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1,
                                selected: @this.get('selectedCategory'),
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

                $('#select-category').on('change', function(e) {
                    @this.set('selectedCategory', e.target.value);
                });

                let selected = $("<option selected='selected'></option>")
                    .val(@this.get('selectedCategory'))
                    .text(@this.get('selectedCategoryLabel'));
            $("#select-category").append(selected).trigger('change');
        }
    });

</script>
@endscript