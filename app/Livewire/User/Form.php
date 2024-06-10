<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $userId;
    public $name, $email, $password;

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
		}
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
            'password' => Hash::make($validated['password'])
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
