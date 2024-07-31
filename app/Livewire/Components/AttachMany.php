<?php

namespace App\Livewire\Components;

use App\Livewire\Notification\Notificationable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AttachMany extends ModalComponent
{
  use LivewireAlert;

  public $parentModel, $parentModelId, $parentModelBasename, $relatedModelBasename, $relatedModelBasenamePluralForm;
  public $itemsSelectRoute, $selectedItems = [], $selectedItemLabel;
  public $attachSuccessMessage;

  public static function closeModalOnClickAway(): bool
  {
    return false;
  }

  public function save()
  {
    try {
      DB::beginTransaction();
      $this->parentModel->{$this->relatedModelBasenamePluralForm}()->attach($this->selectedItems);
      DB::commit();
      $this->alert('success', Arr::get($this->attachSuccessMessage, 'title'), [
        'position' => 'center',
        'timer' => '2000',
        'toast' => false,
        'text' => Arr::get($this->attachSuccessMessage, 'subtitle')
      ]);
      $this->dispatch('refresh');
      $this->closeModal();
    } catch (\Throwable $th) {
      DB::rollBack();
      $this->alert('error', 'Items Attachment Failed', [
        'position' => 'center',
        'timer' => '2000',
        'toast' => false,
        'text' => 'There was a problem attaching the users. Please try again.',
      ]);
    }
  }

  public function mount(
    int $parentModel,
    string $parentModelBasename,
    string $relatedModelBasename,
    string $itemsSelectRoute,
    array $attachSuccessMessage = ['title' => 'Items Attached', 'subtitle' => 'Selected items has been attached.']
  ) {
    $this->parentModel = "App\\Models\\{$parentModelBasename}"::find($parentModel);
    $this->parentModelId = object_get($this->parentModel, 'id');
    $this->parentModelBasename = $parentModelBasename;
    $this->relatedModelBasename = $relatedModelBasename;
    $this->itemsSelectRoute = $itemsSelectRoute;
    $this->relatedModelBasenamePluralForm = Str::plural(Str::lower($this->relatedModelBasename));
    $this->attachSuccessMessage = [
      'title' => $attachSuccessMessage['title'] ? $attachSuccessMessage['title'] : 'Items Attached',
      'subtitle' => $attachSuccessMessage['subtitle'] ? $attachSuccessMessage['subtitle'] : 'Selected items has been attached.'
    ];
  }

  public function render()
  {
    return view('livewire.components.attach-many');
  }
}
