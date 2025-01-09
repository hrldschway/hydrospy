<div>
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">
                Select Date Range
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
            <form method="POST" wire:submit.prevent="download" wire:keydown.enter="download">
                <div class="row mb-6">
                    <div class="col-sm-6">
                        <label for="kt_td_picker_linked_1_input" class="form-label">From</label>
                        <div class="d-flex flex-column">
                            <div class="input-group log-event" id="kt_td_picker_linked_1" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                <input wire:model="startDate" id="kt_td_picker_linked_1_input" type="text" class="form-control" data-td-target="#kt_td_picker_linked_1"/>
                                <span class="input-group-text" data-td-target="#kt_td_picker_linked_1" data-td-toggle="datetimepicker">
                                    <i class="ki-duotone ki-calendar fs-2"><span class="path1"></span><span class="path2"></span></i>
                                </span>
                            </div>
                            @error('startDate')
                                <strong class="text-danger">
                                    {{ $message }}
                                </strong>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label for="kt_td_picker_linked_2_input" class="form-label">To</label>
                        <div class="d-flex flex-column">
                            <div class="input-group log-event" id="kt_td_picker_linked_2" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                <input wire:model="endDate" id="kt_td_picker_linked_2_input" type="text" class="form-control" data-td-target="#kt_td_picker_linked_2"/>
                                <span class="input-group-text" data-td-target="#kt_td_picker_linked_2" data-td-toggle="datetimepicker">
                                    <i class="ki-duotone ki-calendar fs-2"><span class="path1"></span><span class="path2"></span></i>
                                </span>
                            </div>
                            @error('endDate')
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
                        <span class="indicator-label" wire:loading.remove wire:target="download">Download</span>
                        <span class="indicator-progress" wire:loading wire:target="download">
                            Downloading...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
                <!--end::Actions-->
            </form>
        </div>
    </div>
</div>

@script
<script>
    const linkedPicker1Element = document.getElementById("kt_td_picker_linked_1");
    const linkedPicker2Element = document.getElementById("kt_td_picker_linked_2");
    const linked1 = new tempusDominus.TempusDominus(linkedPicker1Element, {
        display: {
            viewMode: "calendar",
            components: {
                decades: true,
                year: true,
                month: true,
                date: true,
                hours: false,
                minutes: false,
                seconds: false,
                clock: false
            }
        }
    });
    const linked2 = new tempusDominus.TempusDominus(linkedPicker2Element, {
        useCurrent: false,
        display: {
            viewMode: "calendar",
            components: {
                decades: true,
                year: true,
                month: true,
                date: true,
                hours: false,
                minutes: false,
                seconds: false,
                clock: false
            }
        }
    });

    //using event listeners
    linkedPicker1Element.addEventListener(tempusDominus.Namespace.events.change, (e) => {
        linked2.updateOptions({
            restrictions: {
            minDate: e.detail.date,
            },
        });
        selectedDate = e.detail.date;
        @this.set('startDate', selectedDate);
    });

    //using subscribe method
    const subscription = linked2.subscribe(tempusDominus.Namespace.events.change, (e) => {
        linked1.updateOptions({
            restrictions: {
            maxDate: e.date,
            },
        });
        selectedDate = e.date;
        @this.set('endDate', selectedDate);
    });
</script>
@endscript
