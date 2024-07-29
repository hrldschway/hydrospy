<div class="card card-custom mb-4">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item Details
            </h3>
        </div>
        <div class="card-toolbar">
            {{-- <button wire:click="$emit('openModal', 'item.sizes.form', {&quot;itemId&quot;:7239})"
                        class="btn btn-sm btn-primary">
                        Attach Size
                    </button>

                    <a wire:click="$emit('openModal', 'item.forms.update', {&quot;itemId&quot;:7239})"
                        class="btn btn-sm btn-primary font-weight-bolder ml-2 cursor-pointer">
                        <i class="icon-md la la-pencil" text-success="" mr-5=""></i>
                    </a> --}}
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-rounded table-flush">
                <tbody>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead" style="width: 20%">
                            Title
                        </td>
                        <td>
                            {{ $notification->title }}
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
                            Message
                        </td>
                        <td>
                            {{ $notification->message }}
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead" style="width: 20%">
                            Creation Date
                        </td>
                        <td>
                            {{ $notification->creation_date }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
