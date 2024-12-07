<?php

namespace App\Livewire\Training\Card;

use App\Enums\CardType;
use App\Models\Card;
use App\Models\Lesson;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CardFormModal extends ModalComponent
{
    use LivewireAlert;

    public $lesson;
    public $card;
    public $title, $content, $type;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['bail', 'required', 'string'],
            'type' => ['bail', 'required', 'string'],
        ];
    }

    public function mount($lessonId, $cardId = null)
    {
        $this->lesson = Lesson::find($lessonId);
        $this->card = Card::findOrNew($cardId);
        if ($this->card->id) {
            $this->title = $this->card->title; 
            $this->content = $this->card->content;
            $this->type = $this->card->type;
        } else {
            $this->type = CardType::DEFAULT;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->card->id) {
            $message = 'Card was successfully updated.';
        } else {
            $message = 'Card was successfully created.';
            $orderCount = $this->lesson->cards->count() + 1;
            $this->card->order = $orderCount; 
        }

        $this->card->lesson_id = $this->lesson->id; 
        $this->card->title = $this->title;
        $this->card->content = $this->content;
        $this->card->type = $this->type;
        $this->card->save();

        $this->dispatch('refreshDatatable')->to(CardDatatable::class);
        $this->dispatch('refresh')->to(CardDetails::class);

        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $message,
        ]);
    }

    public function render()
    {
        $cardTypes = CardType::getValues();

        return view('livewire.training.card.card-form-modal', 
            compact('cardTypes'));
    }
}
