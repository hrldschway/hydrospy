<?php

namespace App\Livewire\Advisory;

use App\Models\Advisory;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $advisoryId;
    public $title, $details, $datePublished;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'details' => ['bail', 'required'],
            'datePublished' => ['bail', 'required', 'date', 'before_or_equal:today']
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
            'date_published' => Carbon::parse($this->datePublished)->format('Y-m-d'),
        ]);

        $this->dispatch('refreshDatatable')->to(DataTable::class);

        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
            ]
        );

        return redirect()->route('advisories.show', $advisory->id);
    }

    public function mount($advisoryId = null)
    {
        $this->advisoryId = $advisoryId;
        if ($advisory = Advisory::find($this->advisoryId)) {
            $this->title = $advisory->title;
            $this->details = $advisory->details;
            $this->datePublished = Carbon::parse($advisory->date_published)->format('F j, Y');
        }
    }
    public function render()
    {
        return view('livewire.advisory.form');
    }
}
