<?php

namespace App\Livewire\Notification;

use App\Models\Notification;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class NotificationDatatable extends DataTableComponent
{
  use LivewireAlert;

  protected $model = Notification::class;

  protected function getListeners()
  {
    return [
      'refreshDatatable' => '$refresh',
      'deleteNotification'
    ];
  }

  public function configure(): void
  {
    $this->setPrimaryKey('id');
    $this->setSearchDebounce(1000);
    $this->setEmptyMessage('No Notifications Found');
  }

  public function confirmDelete(Notification $notification)
  {
    $this->alert('warning', 'Delete Notification', [
      'position' => 'center',
      'timer' => '',
      'toast' => false,
      'text' => 'This notification will be removed from your list.',
      'showConfirmButton' => true,
      'onConfirmed' => 'deleteNotification',
      'confirmButtonText' => 'Delete',
      'showCancelButton' => true,
      'onDismissed' => '',
      'reverseButtons' => true,
      'data' => ['notification' => $notification->id]
    ]);
  }

  public function deleteNotification($data)
  {
    if ($notification = Notification::find(Arr::get($data, 'notification'))) {
      $notification->delete();

      return $this->alert('success', 'Notification Deleted', [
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
      Column::make('Message', 'message'),
      Column::make('Action')
        ->label(function ($row, Column $column) {
          return view('livewire.notification.notification-datatable', ['notification' => $row])->render();
        })->html()
    ];
  }
}
