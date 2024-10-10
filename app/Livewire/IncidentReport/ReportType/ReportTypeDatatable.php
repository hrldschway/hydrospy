<?php

namespace App\Livewire\IncidentReport\ReportType;

use App\Models\ReportType;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ReportTypeDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = ReportType::class;
  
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
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('')
            ->label(function ($row, Column $column) {
                return view('livewire.incident-report.report-type.report-type-datatable', ['reportType' => $row])->render();
            })->html()
        ];
    }
}
