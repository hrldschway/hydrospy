<?php

namespace App\Livewire\IncidentReport;

use App\Models\IncidentReport;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;

class IncidentReportDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = IncidentReport::class;
  
    protected function getListeners()
    {
      return [
        'refreshDatatable' => '$refresh',
      ];
    }
  
    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Incident Reports Found');
    }
  
    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->hideIf(true),
            Column::make('Reported By', 'user.name')->searchable()->sortable(),
            Column::make('Status', 'status'),
            Column::make('Address', 'address'),
            DateColumn::make('Date Reported', 'report_at')->outputFormat('F j, Y h:i:s A')->sortable(),
            Column::make('')
            ->label(function ($row, Column $column) {
                return view('livewire.incident-report.incident-report-datatable', ['incidentReport' => $row])->render();
            })->html()
        ];
    }
}
