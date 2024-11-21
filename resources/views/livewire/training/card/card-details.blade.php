<div>
    <div class="card card-custom mb-6">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Card Details
                </h3>
            </div>
            <div class="card-toolbar">
                <span wire:click="$dispatch('openModal', { component: 'training.card.card-form-modal', arguments: { lessonId: {{ $lesson->id }}, cardId: {{ $card->id }}} })"
                    class="cursor-pointer">
                    <i class="ki-duotone ki-notepad-edit text-hover-primary fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="table-responsive">
                <table class="table table-rounded table-flush">
                    <tbody>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Lesson
                            </td>
                            <td>
                                {{ $card->lesson->title }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Type
                            </td>
                            <td>
                                {{ $card->type }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Title
                            </td>
                            <td>
                                {{ $card->title }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Content
                            </td>
                            <td>
                                {{ $card->content }}
                            </td>
                        </tr>
                        <tr class="py-3 fw-semibold border-bottom border-gray-300 fs-6">
                            <td class="lead align-middle text-muted" style="width: 20%">
                                Order
                            </td>
                            <td>
                                {{ $card->order }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>  
</div>
