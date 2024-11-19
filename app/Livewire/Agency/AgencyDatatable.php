<?php

namespace App\Livewire\Agency;

use App\Models\Agency;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class AgencyDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = Agency::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteAgency',
        ];
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Agencies Found');
    }

    public function confirmDelete(Agency $agency)
    {
        $this->alert('warning', 'Delete Agency', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This agency will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAgency',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['agency' => $agency->id]
        ]);
    }

    public function deleteAgency($data)
    {
        if ($agency = Agency::find(Arr::get($data, 'agency'))) {
            $agency->delete();

            return $this->alert('success', 'Agency Deleted', [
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
            Column::make('Type', 'type'),
            Column::make('Contact Number', 'contact_number'),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view('livewire.agency.agency-datatable', ['agency' => $row])->render();
                })->html()
        ];
    }
}
