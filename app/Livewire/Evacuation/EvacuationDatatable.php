<?php

namespace App\Livewire\Evacuation;

use App\Models\Evacuation;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class EvacuationDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = Evacuation::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteEvacuation',
        ];
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Evacuations Found');
    }

    public function confirmDelete(Evacuation $evacuation)
    {
        $this->alert('warning', 'Delete Evacuation', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This evacuation will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteEvacuation',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['evacuation' => $evacuation->id]
        ]);
    }

    public function deleteEvacuation($data)
    {
        if ($evacuation = Evacuation::find(Arr::get($data, 'evacuation'))) {
            $evacuation->delete();

            return $this->alert('success', 'Evacuation Deleted', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->hideIf(true),
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Capacity', 'capacity'),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view(
                        'livewire.evacuation.evacuation-datatable',
                        ['evacuation' => $row]
                    )->render();
                })->html()
        ];
    }
}
