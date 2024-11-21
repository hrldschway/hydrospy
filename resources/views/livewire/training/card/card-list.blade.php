<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            Cards
        </div>

        <div class="card-toolbar">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <button onclick="Livewire.dispatch('openModal', { component: 'training.card.card-form-modal', arguments: { lessonId: {{ $lesson->id }}} })"
                    class="btn btn-light-primary">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    Add Card
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @livewire('training.card.card-datatable', ['lessonId' => $lesson->id], key('cards-datatable'))
    </div>
</div>
