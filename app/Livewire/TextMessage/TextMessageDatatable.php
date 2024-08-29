<?php

namespace App\Livewire\TextMessage;

use App\Models\TextMessage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class TextMessageDatatable extends DataTableComponent
{
  use LivewireAlert;

  protected $model = TextMessage::class;

  protected function getListeners()
  {
    return [
      'deleteTextMessage',
      'refreshDatatable' => '$refresh'
    ];
  }

  public function configure(): void
  {
    $this->setPrimaryKey('id');
    $this->setSearchDebounce(1000);
    $this->setEmptyMessage('No Text Message Found');
    $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
      if ($column->isHtml() && $columnIndex === 3) {
        return [
          'default' => true,
          'class' => 'd-flex d-inline-block justify-content-end',
        ];
      }
      return ['default' => true];
    });
  }

  public function columns(): array
  {
    return [
      Column::make('ID', 'id')->hideIf(true),
      Column::make('Message', 'message')->searchable()->sortable(),
      Column::make('Sender', 'sender')->searchable(),
      Column::make('')->label(function ($row, Column $column) {
        return view('livewire.text-message.text-message-datatable', ['textMessage' => $row])->render();
      })->html()
    ];
  }
}
