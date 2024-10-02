<?php

namespace App\Livewire\SensorGroup;

use App\Models\SensorGroup;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class SensorGroupDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = SensorGroup::class;
  
    protected function getListeners()
    {
      return [
        'refreshDatatable' => '$refresh',
        'deleteSensorGroup'
      ];
    }
  
    public function configure(): void
    {
      $this->setPrimaryKey('id');
      $this->setSearchDebounce(1000);
      $this->setEmptyMessage('No Sensor Groups Found');
    }
  
    public function confirmDelete(SensorGroup $sensorGroup)
    {
      $this->alert('warning', 'Delete Sensor Group', [
        'position' => 'center',
        'timer' => '',
        'toast' => false,
        'text' => 'This sensor group will be removed from your list.',
        'showConfirmButton' => true,
        'onConfirmed' => 'deleteSensorGroup',
        'confirmButtonText' => 'Delete',
        'showCancelButton' => true,
        'onDismissed' => '',
        'reverseButtons' => true,
        'data' => ['sensorGroup' => $sensorGroup->id]
      ]);
    }
  
    public function deleteSensorGroup($data)
    {
      if ($sensorGroup = SensorGroup::find(Arr::get($data, 'sensorGroup'))) {
        $sensorGroup->delete();
  
        return $this->alert('success', 'Sensor Group Deleted', [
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
        Column::make('')
          ->label(function ($row, Column $column) {
            return view('livewire.sensor-group.sensor-group-datatable', ['sensorGroup' => $row])->render();
          })->html()
      ];
    }
}
