<?php

namespace App\Livewire\IncidentReport;

use App\Enums\IncidentReportStatus;
use App\Models\IncidentReport;
use Illuminate\Database\Eloquent\Builder;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateRangeFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class IncidentReportDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = IncidentReport::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh'
        ];
    }

    public function builder(): Builder
    {
        return IncidentReport::query()->orderBy('report_at', 'desc');
    }

    public function filters(): array
    {
        return [
            DateRangeFilter::make('Report Period')
                ->setFilterPillValues([0 => 'minDate', 1 => 'maxDate'])
                ->setFilterDefaultValue([
                    'minDate' => now()->subDays(7)->format('Y-m-d'),
                    'maxDate' => now()->format('Y-m-d')
                ])
                ->filter(function (Builder $builder, array $dateRange) {
                    $this->dispatch('updateDateRangeFilter', [
                        'minDate' => $dateRange['minDate'] . " 00:00:00",
                        'maxDate' => $dateRange['maxDate'] . " 23:59:59"
                    ])->to(IncidentReportList::class);
                    $builder->whereBetween(
                        'incident_reports.report_at',
                        [$dateRange['minDate'] . " 00:00:00", $dateRange['maxDate'] . " 23:59:59"]
                    );
                }),

            SelectFilter::make('Status')
                ->options([
                    IncidentReportStatus::IN_PROGRESS => IncidentReportStatus::IN_PROGRESS,
                    IncidentReportStatus::ACCEPTED => IncidentReportStatus::ACCEPTED,
                    IncidentReportStatus::REJECTED => IncidentReportStatus::REJECTED,
                ])
                ->filter(function (Builder $builder, string $value) {
                    $this->dispatch('updateStatus', $value);
                    $builder->where('incident_reports.status', $value);
                }),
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
            Column::make('Report Type', 'reportType.name')->searchable()->sortable(),
            Column::make('Status', 'status')->searchable()->sortable(),
            DateColumn::make('Date Reported', 'report_at')->outputFormat('F j, Y h:i:s A')->sortable(),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view('livewire.incident-report.incident-report-datatable', ['incidentReport' => $row])->render();
                })->html()
        ];
    }
}
