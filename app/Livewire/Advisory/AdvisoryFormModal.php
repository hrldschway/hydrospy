<?php

namespace App\Livewire\Advisory;

use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Advisory;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AdvisoryFormModal extends ModalComponent
{
  use LivewireAlert;

  public $advisoryId;
  public $title, $details, $datePublished;
  public $modalId = 'address-form';
  public $provinceId, $cityId, $barangayId;

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh',
      'selectedProvinceChanged' => 'getSelectedProvince',
      'selectedCityChanged' => 'getSelectedCity',
      'selectedBarangayChanged' => 'getSelectedBarangay'
    ];
  }

  protected function rules()
  {
    return [
      'title' => ['bail', 'required'],
      'details' => ['bail', 'required'],
      'datePublished' => ['bail', 'required', 'date', 'before_or_equal:' . Carbon::now()]
    ];
  }

  public function getSelectedProvince($value)
  {
    $this->provinceId = Arr::get($value, 'selectedProvince');
    $this->dispatch('updateProvinceId', ['provinceId' => Arr::get($value, 'selectedProvince')])
      ->to(SelectMunicipality::class);
  }

  public function getSelectedCity($value)
  {
    $this->cityId = Arr::get($value, 'selectedCity');
    $this->dispatch('updateCityId', ['cityId' => Arr::get($value, 'selectedCity')])
      ->to(SelectBarangay::class);
  }

  public function getSelectedBarangay($value)
  {
    $this->barangayId = Arr::get($value, 'selectedBarangay');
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
      'province_id' => $this->provinceId,
      'city_id' => $this->cityId != null ? $this->cityId : null,
      'barangay_id' => $this->barangayId != null ? $this->barangayId : null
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

      if ($advisory->province_id != null) {
        $this->provinceId = $advisory->province_id;
      }

      if ($advisory->city_id != null) {
        $this->cityId = $advisory->city_id;
      }

      if ($advisory->barangay_id != null) {
        $this->barangayId = $advisory->barangay_id;
      }
    }
  }

  public function render()
  {
    return view('livewire.advisory.advisory-form-modal');
  }
}
