<?php

namespace App\Livewire\Advisory;

use App\Models\Advisory;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;

class AdvisoryDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = Advisory::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteAdvisory',
        ];
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Advisories Found');
    }

    public function confirmDelete(Advisory $advisory)
    {
        $this->alert('warning', 'Delete Advisory', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This advisory will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAdvisory',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['advisory' => $advisory->id]
        ]);
    }

    public function deleteAdvisory($data)
    {
        if ($advisory = Advisory::find(Arr::get($data, 'advisory'))) {
            $advisory->delete();

            return $this->alert('success', 'Advisory Deleted', [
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
            Column::make('Title', 'title')->searchable()->sortable(),
            Column::make('Details', 'details')->format(fn($value, $row, Column $column) => Str::words(strip_tags($row->details), 7)),
            DateColumn::make('Date Published', 'date_published')->outputFormat('F j, Y')->sortable(),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view('livewire.advisory.advisory-datatable', ['advisory' => $row])->render();
                })->html()
        ];
    }
}
