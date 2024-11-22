<?php

namespace App\Livewire\Training\Card;

use App\Models\Lesson;
use Livewire\Component;

class CardList extends Component
{
    public $lesson;

    public function mount($lessonId)
    {
        $this->lesson = Lesson::find($lessonId);
    }

    public function render()
    {
        return view('livewire.training.card.card-list');
    }
}
