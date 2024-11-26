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
                @if ($card->is_visible)
                    <button wire:click="hide({{ $card->id }})" class="btn btn-sm btn-danger mx-3">
                        Hide Card
                    </button>
                @else
                    <button wire:click="display({{ $card->id }})" class="btn btn-sm btn-primary mx-3">
                        Display Card
                    </button>
                @endif
                @if ($card->media)
                    <a wire:click="confirmDeleteFile({{ $card->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                        Remove Photo
                    </a>
                @else
                    @livewire(
                            'uploads.upload-url',
                        [
                            'model' => $card,
                            'sourceClass' => get_class($card),
                            'parentLivewireComponent' => 'card.card-details',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Photo',
                        ],
                        key('profile-photo-' . $card->id),
                    )
                @endif
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="row">
                <div class="col-md-3">
                    @if ($card->media)
                        @php
                            $data = json_decode($card->media, true);
                            $cdnUrl = $data['cdnUrl'];
                        @endphp
                        <div class="rounded" style="
                            width: 100%; 
                            height: 200px; 
                            background-size: cover;
                            background-position: center;
                            background-repeat: no-repeat;
                            background-image: url('{{ $cdnUrl }}')"
                            >
                        </div>
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-light-primary rounded" style="height: 200px; width: 100%">
                            <span class="symbol-label text-primary fs-2hx fw-bold">{{ getNameInitials($card->title) }}</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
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
    </div>  

    @if ($card->type == App\Enums\CardType::CARD_OPTION)
        <div class="card card-custom mb-6">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Card Options
                    </h3>
                </div>
        
                <div class="card-toolbar">
                    <button wire:click="$dispatch('openModal', { component: 'training.card.card-option.card-option-form-modal', arguments: { cardId: {{ $card->id }}} })"
                        class="btn btn-sm text-center btn-primary" type="button">
                        Add Card Option
                    </button>
                </div>
            </div>
        
            <div class="card-body pt-5">
                <div class="table-responsive">
                    <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                        <thead>
                            <th class="text-uppercase fw-bold text-muted">
                                Title
                            </th>
                            <th class="text-uppercase fw-bold text-muted">
                                Correct
                            </th>
                            <th></th>
                        </thead>
                        <tbody>  
                            @foreach ($cardOptions as $cardOption)
                                <tr>
                                    <td>
                                        {{ $cardOption->title }}
                                    </td>  
                                    <td>
                                        @if($cardOption->is_correct)
                                            <i class="ki-duotone ki-toggle-on text-success fs-2x">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        @else
                                            <i wire:click="update({{ $cardOption->id }})" 
                                                class="ki-duotone ki-toggle-off fs-2x cursor-pointer">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        @endif
                                    </td>  
                                    <td class="text-end">
                                        <span wire:click="$dispatch('openModal', { component: 'training.card.card-option.card-option-form-modal', arguments: { cardId: {{ $card->id }}, cardOptionId: {{ $cardOption->id }}} })" 
                                            class="cursor-pointer me-2"
                                            title="Edit card option" data-bs-toggle="tooltip">
                                            {!! getIcon('notepad-edit', 'text-hover-primary fs-3', '', 'i') !!}
                                        </span>
                                        <span wire:click="delete({{ $cardOption->id }})" class="cursor-pointer"
                                            title="Delete card option" data-bs-toggle="tooltip">
                                            {!! getIcon('trash', 'text-hover-danger fs-3', '', 'i') !!}
                                        </span>
                                    </td>    
                                </tr>
                            @endforeach                
                        </tbody>
                    </table>
                </div>
        
                @if ($cardOptions->isEmpty())
                    <div class="d-flex justify-content-center align-items-center h-100 w-100 mt-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="ki-duotone ki-delete-folder fs-5x">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <span class="text-muted fs-7 mb-1">There are currently no card options for this card.</span>
                        </div>
                    </div>
                @endif
        
                @if (method_exists($cardOptions, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $cardOptions->links() }}
                    </div>
                @endif
            </div>
        </div> 
    @endif
</div>
