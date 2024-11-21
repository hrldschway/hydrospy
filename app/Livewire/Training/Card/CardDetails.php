<?php

namespace App\Livewire\Training\Card;

use App\Models\Card;
use App\Models\Lesson;
use Livewire\Component;

class CardDetails extends Component
{
    public $lesson;
    public $card;

    protected $listeners = ['refresh' => '$refresh'];

    public function mount($lessonId, $cardId)
    {
        $this->lesson = Lesson::find($lessonId);
        $this->card = Card::find($cardId);
    }

    public function render()
    {
        return view('livewire.training.card.card-details');
    }
}
