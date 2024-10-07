<?php

namespace App\Livewire\Advisory;

use App\Models\Advisory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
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
    $user = Auth::user();

    $statusMessage = $this->advisoryId
      ? 'The advisory was updated.'
      : 'The advisory was created.';

    Advisory::updateOrCreate(['id' => $this->advisoryId], [
      'user_id' => auth()->user()->id,
      'title' => $this->title,
      'details' => $this->details,
      'date_published' => Carbon::parse($this->datePublished)->format('Y-m-d H:i:s'),
      'province_id' => $user->province_id != null ? $user->province_id : null,
      'city_id' => $user->city_id != null ? $user->city_id : null,
      'barangay_id' => $user->barangay_id != null ? $user->barangay_id : null
    ]);

    $this->dispatch('refreshDatatable')->to(AdvisoryDatatable::class);

    $this->closeModal();
    $this->alert('success', '',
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
