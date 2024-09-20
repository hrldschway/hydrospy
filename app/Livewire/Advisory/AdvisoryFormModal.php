<?php

namespace App\Livewire\Advisory;

use App\Models\Advisory;
use Illuminate\Support\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AdvisoryFormModal extends ModalComponent
{
  use LivewireAlert;

  public $advisoryId;
  public $title, $details, $datePublished;

  protected function rules()
  {
    return [
      'title' => ['bail', 'required'],
      'details' => ['bail', 'required'],
      'datePublished' => ['bail', 'required', 'date', 'before_or_equal:' . Carbon::now()]
    ];
  }


  public function save()
  {
    $this->validate();

    $statusMessage = $this->advisoryId
      ? 'The advisory was updated.'
      : 'The advisory was created.';

    $advisory = Advisory::updateOrCreate(['id' => $this->advisoryId], [
      'user_id' => auth()->user()->id,
      'title' => $this->title,
      'details' => $this->details,
      'date_published' => Carbon::parse($this->datePublished)->format('Y-m-d H:i:s'),
    ]);

    $this->dispatch('refreshDatatable')->to(AdvisoryDatatable::class);

    $this->closeModal();
    $this->alert(
      'success',
      '',
      [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => $statusMessage,
      ]
    );
  }

  public function mount($advisoryId = null)
  {
    $this->advisoryId = $advisoryId;
    $this->datePublished = Carbon::now()->format('m/d/Y H:i');
    if ($advisory = Advisory::find($this->advisoryId)) {
      $this->title = $advisory->title;
      $this->details = $advisory->details;
      $this->datePublished = $advisory->date_published->format('m/d/Y H:i');
    }
  }

  public function render()
  {
    return view('livewire.advisory.advisory-form-modal');
  }
}
