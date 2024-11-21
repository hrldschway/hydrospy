<?php

namespace App\Livewire\Training\Course;

use App\Models\Course;
use Livewire\Component;

class CourseDetails extends Component
{
    public $course;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
        ];
    }

    public function mount($courseId)
    {
        $this->course = Course::find($courseId);
    }

    public function render()
    {
        return view('livewire.training.course.course-details');
    }
}
