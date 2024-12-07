<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

class UserDatatable extends DataTableComponent
{
  use LivewireAlert;

  protected $model = User::class;

  protected function getListeners()
  {
    return [
      'refreshDatatable' => '$refresh',
      'deleteUser',
    ];
  }

  public function builder(): Builder
  {
    return User::select('users.*');
  }

  public function configure(): void
  {
    $this->setPrimaryKey('id');
    $this->setSearchDebounce(1000);
    $this->setEmptyMessage('No Users Found');
  }

  public function confirmDelete(User $user)
  {
    $this->alert('warning', 'Delete User', [
      'position' => 'center',
      'timer' => '',
      'toast' => false,
      'text' => 'This user will be removed from your list.',
      'showConfirmButton' => true,
      'onConfirmed' => 'deleteUser',
      'confirmButtonText' => 'Delete',
      'showCancelButton' => true,
      'onDismissed' => '',
      'reverseButtons' => true,
      'data' => ['user' => $user->id]
    ]);
  }

  public function deleteUser($data)
  {
    if ($user = User::find(Arr::get($data, 'user'))) {
      $user->delete();

      return $this->alert('success', 'User Deleted', [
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
      Column::make('User')
        ->label(function ($row, Column $column) {
          return view('pages.apps.user-management.users.columns._user', ['user' => $row])->render();
        })->html(),
      // Column::make('Role')
      //   ->label(function ($row, Column $column) {
      //     $roles = $row->roles()->select('name')->pluck('name');
      //     return view('pages.apps.user-management.users.columns._role', ['user' => $row, 'roles' => $roles])->render();
      //   })->html(),
      Column::make('Last Login')
        ->label(function ($row, Column $column) {
          return sprintf('<div class="badge badge-light fw-bold">%s</div>', $row->last_login_at ? $row->last_login_at->diffForHumans() : $row->updated_at->diffForHumans());
        })->html()->sortable(),
      Column::make('Joined Date')
        ->label(function ($row, Column $column) {
          return sprintf('<div class="text-nowrap">%s</div>', $row->created_at->format('M d, Y h:i a'));
        })->html(),
      Column::make('')
        ->label(function ($row, Column $column) {
          return view('livewire.user.columns.actions', ['user' => $row])->render();
        })->html()
    ];
  }
}
