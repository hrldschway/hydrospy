<?php

namespace App\Livewire\Components\InputField;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DateInput extends ModalComponent
{
  use LivewireAlert;

  public $modelName, $modelId, $modelAttribute, $modelAttributeLabel;
  public $date, $inputLabel, $inputDateType;

  public function save()
  {
    try {
      DB::beginTransaction();
      switch ($this->inputDateType) {
        case 'date':
          $selectedDate = Carbon::parse($this->date)->format('Y-m-d');
          break;
        case 'time':
          $selectedDate = Carbon::parse($this->date)->format('H:i:s');
          break;
        default:
          $selectedDate = $this->date;
          break;
      }

      if ($model = "App\\Models\\{$this->modelName}"::find($this->modelId)) {
        $model->{$this->modelAttribute} = $selectedDate;
        $model->save();
      }
      DB::commit();

      $this->dispatch('refresh');
      $this->closeModal();
      $this->alert('success', Str::title($this->modelName) . ' Updated', [
        'position' => 'center',
        'timer' => '1500',
        'toast' => false,
        'text' => Str::title($this->modelAttributeLabel ?? $this->modelAttribute) . ' has been updated.',
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }

  public function mount(string $modelName, string $modelId, string $modelAttribute, string $inputLabel, $inputDateType = 'date', ?string $modelAttributeLabel)
  {
    $this->modelName = $modelName;
    $this->modelId = $modelId;
    $this->modelAttribute = $modelAttribute;
    $this->modelAttributeLabel = $modelAttributeLabel;
    $this->inputLabel = $inputLabel;
    $this->inputDateType = $inputDateType;
  }

  public function render()
  {
    return view('livewire.components.input-field.date-input');
  }
}
