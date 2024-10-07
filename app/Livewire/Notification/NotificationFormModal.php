<?php

namespace App\Livewire\Notification;

use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\Notification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class NotificationFormModal extends ModalComponent
{
  use LivewireAlert;

  public $notificationId;
  public $title, $message;
  public $modalId = 'notification-form-modal';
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
      'message' => ['bail', 'required']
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
    $user = Auth::user();

    $statusMessage = $this->notificationId
      ? 'The notifiication was updated.'
      : 'The notification was created.';

    $notification = Notification::updateOrCreate(['id' => $this->notificationId], [
      'title' => $this->title,
      'message' => $this->message,
      'url' => '',
      'province_id' => $user->province_id != null ? $user->province_id : null,
      'city_id' => $user->city_id != null ? $user->city_id : null,
      'barangay_id' => $user->barangay_id != null ? $user->barangay_id : null
    ]);

    $notification->data = json_encode([
      'id' => $notification->id,
      'url' => 'notifications/' . $notification->id
    ]);
    $notification->save();

    $this->dispatch('refreshDatatable')->to(NotificationDatatable::class);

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

  public function mount($notificationId = null)
  {
    $this->notificationId = $notificationId;
    if ($notification = Notification::find($this->notificationId)) {
      $this->title = $notification->title;
      $this->message = $notification->message;

      if ($notification->province_id != null) {
        $this->provinceId = $notification->province_id;
      }

      if ($notification->city_id != null) {
        $this->cityId = $notification->city_id;
      }

      if ($notification->barangay_id != null) {
        $this->barangayId = $notification->barangay_id;
      }
    }
  }

  public function render()
  {
    return view('livewire.notification.notification-form-modal');
  }
}
