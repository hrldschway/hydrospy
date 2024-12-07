<div class="card card-custom mb-6">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Notification Details
            </h3>
        </div>
        <div class="card-toolbar">
            <button wire:click="sendNotification" wire:loading.attr="disabled" wire:target="sendNotification"
                class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Send Notification"
                @if ($notification->is_sent) disabled @endif>
                <i class="ki-duotone ki-send">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <div wire:loading wire:target="sendNotification">
                    Sending Notification...
                </div>
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-rounded table-flush">
                <tbody>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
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
                        <td class="lead align-middle" style="width: 20%">
                            Scheduled To Send
                        </td>
                        <td>
                            @if ($notification->scheduled_date)
                                {{ $notification->scheduled_date }}
                            @else
                                <button
                                    wire:click="$dispatch('openModal', { component: 'components.input-field.date-input', arguments: {
                                      modelName: 'Notification', modelId: {{ $notification->id }}, modelAttribute: 'schedule_at',
                                      modelAttributeLabel: 'schedule date', inputLabel: 'Schedule Date', 'inputDateType': 'datetime'
                                    } })"
                                    class="btn btn-sm btn-icon btn-primary" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Add a Schedule">
                                    <i class="ki-duotone ki-plus fs-1">
                                        <span class="path1"></span><span class="path2"></span>
                                        <span class="path3"></span><span class="path4"></span>
                                    </i>
                                </button>
                            @endif
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
                            Already Sent
                        </td>
                        <td>
                            <div class="symbol symbol-30px">
                                <div class="symbol-label fs-4x fw-semibold text-success">
                                    @if ($notification->is_sent)
                                        <i class="ki-duotone ki-check-circle fs-2x text-success">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    @else
                                        <i class="ki-duotone ki-cross-circle fs-2x text-danger">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                        <td class="lead align-middle" style="width: 20%">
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
