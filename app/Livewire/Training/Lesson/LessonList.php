<?php

namespace App\Livewire\Training\Lesson;

use App\Models\Course;
use Livewire\Component;

class LessonList extends Component
{
    public $course;

    public function mount($courseId)
    {
        $this->course = Course::find($courseId);
    }

    public function render()
    {
        return view('livewire.training.lesson.lesson-list');
    }
}
