<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class SensorDatatable extends DataTableComponent
{
  use LivewireAlert;

  protected $model = Sensor::class;

  protected $queryString = [
    'table-search' => ['except' => ''],
    'page' => ['except' => 1],
  ];

  protected function getListeners()
  {
    return [
      'refreshDatatable' => '$refresh',
      'pinSensor',
      'UnpinSensor',
      'deleteSensor'
    ];
  }

  public function configure(): void
  {
    $this->setPrimaryKey('id');
    $this->setSearchDebounce(1000);
    $this->setEmptyMessage('No Sensors Found');
    $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
      if ($column->isHtml() && $columnIndex === 4) {
        return [
          'default' => true,
          'class' => 'd-flex d-inline-block justify-content-end',
        ];
      }
      return ['default' => true];
    });
  }

  public function pin(Sensor $sensor) 
    {
        $this->alert('warning', 'Pin to Dashboard', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Pinning this sensor will unpin the other one. Are you sure you want to proceed?',
            'showConfirmButton' => true,
            'onConfirmed' => 'pinSensor',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['sensor' => $sensor->id]
        ]);
    }

    public function pinSensor($data)
    {
        if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
            $user = User::find(auth()->user()->id);
            $user->pinned_sensor_id = $sensor->id;
            $user->save();

            $this->dispatch('refreshDatatable');

            return $this->alert('success', 'The sensor was successfully pinned to the dashboard.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function unpin(Sensor $sensor) 
    {
        $this->alert('warning', 'Unpin to Dashboard', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to unpin this sensor?',
            'showConfirmButton' => true,
            'onConfirmed' => 'unpinSensor',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['sensor' => $sensor->id]
        ]);
    }

    public function unpinSensor($data)
    {
        if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
            $user = User::find(auth()->user()->id);
            $user->pinned_sensor_id = null;
            $user->save();

            $this->dispatch('refreshDatatable');

            return $this->alert('success', 'The sensor was successfully unpinned from the dashboard.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

  public function confirmDelete(Sensor $sensor)
  {
    $this->alert('warning', 'Delete Sensor', [
      'position' => 'center',
      'timer' => '',
      'toast' => false,
      'text' => 'This sensor will be removed from your list.',
      'showConfirmButton' => true,
      'onConfirmed' => 'deleteSensor',
      'confirmButtonText' => 'Delete',
      'showCancelButton' => true,
      'onDismissed' => '',
      'reverseButtons' => true,
      'data' => ['sensor' => $sensor->id]
    ]);
  }

  public function deleteSensor($data)
  {
    if ($sensor = Sensor::find(Arr::get($data, 'sensor'))) {
      $sensor->delete();

      return $this->alert('success', 'Sensor Deleted', [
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
      Column::make('Code', 'code')->searchable()->sortable(),
      Column::make('Type', 'type'),
      Column::make('Address')
        ->label(function ($row, Column $column) {
          return view('livewire.sensor.sensor-address', ['sensor' => $row])->render();
        })->html(),
      Column::make('End User', 'end_user'),
      Column::make('Date Installed', 'date_installed')
        ->format(fn ($value, $row, Column $column) => '
            <div class="d-flex align-items-center">
              <a class="text-nowrap text-uppercase">
                  ' . date('M-d-Y', strtotime($row->date_installed)) . '
              </a>
            </div>
        ')->html(),
      Column::make('')
        ->label(function ($row, Column $column) {
          return view('livewire.sensor.sensor-datatable', ['sensor' => $row])->render();
        })->html()
    ];
  }
}
