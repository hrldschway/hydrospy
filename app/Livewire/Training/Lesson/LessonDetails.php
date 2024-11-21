<?php

namespace App\Livewire\Training\Lesson;

use App\Models\Lesson;
use Livewire\Component;

class LessonDetails extends Component
{
    public $lesson;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
        ];
    }

    public function mount($lessonId)
    {
        $this->lesson = Lesson::find($lessonId);
    }

    public function render()
    {
        return view('livewire.training.lesson.lesson-details');
    }
}
