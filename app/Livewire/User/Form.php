<?php

namespace App\Livewire\User;

use App\Livewire\Components\Select\SelectBarangay;
use App\Livewire\Components\Select\SelectMunicipality;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $userId;
    public $name, $email, $password;
    public $modalId = 'form';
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
            'name' => ['bail', 'required'],
            'email' => ['bail', 'required', 'email', Rule::unique('users', 'email')
            ->ignore($this->userId ?? null)],
            'password' => ['bail', 'required']
        ];
    }

    public function mount($userId = null)
	{
		$this->userId = $userId;
		if ($this->userId) {
			$user = User::find($userId);
            $this->name = $user->name;
            $this->email = $user->email;
            $this->password = $user->password;

            if ($user->province_id != null) {
                $this->provinceId = $user->province_id;
            }

            if ($user->city_id != null) {
                $this->cityId = $user->city_id;
            }

            if ($user->barangay_id != null) {
                $this->barangayId = $user->barangay_id;
            }
		}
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
        $validated = $this->validate();

		$statusMessage = $this->userId ? 
		'The user was successfully updated.' : 
		'The user was successfully created.';

        $validated = User::updateOrCreate(['id' => $this->userId], [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'province_id' => $this->provinceId,
            'city_id' => $this->cityId != null ? $this->cityId : null,
            'barangay_id' => $this->barangayId != null ? $this->barangayId : null
        ]);

        $this->closeModal();
        $this->dispatch('user-saved');
		$this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.user.form');
    }
}
