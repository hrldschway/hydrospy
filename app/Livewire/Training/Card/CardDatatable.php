<?php

namespace App\Livewire\Training\Card;

use App\Models\Card;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\BooleanColumn;

class CardDatatable extends DataTableComponent
{
    use LivewireAlert;

    public $lesson;
    protected $model = Card::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteCard',
        ];
    }

    public function mount($lessonId)
    {
        $this->lesson = Lesson::find($lessonId);
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Cards Found');
    }

    public function confirmDelete(Card $card)
    {
        $this->alert('warning', 'Delete Card', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This card will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCard',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['card' => $card->id]
        ]);
    }

    public function deleteCard($data)
    {
        if ($card = Card::find(Arr::get($data, 'card'))) {
            $card->delete();

            return $this->alert('success', 'Card\'s Deleted', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function builder(): Builder
    {
        return Card::query()->where('lesson_id', $this->lesson->id);
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->hideIf(true),
            Column::make('Title', 'title')->searchable()->sortable(),
            Column::make('Content', 'content'),
            Column::make('Type', 'type'),
            BooleanColumn::make('Visible', 'is_visible'),
            Column::make('Order', 'order')->sortable(),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view(
                        'livewire.training.card.card-datatable',
                            ['card' => $row, 'lesson' => $this->lesson]
                    )->render();
                })->html()
        ];
    }
}
