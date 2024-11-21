<?php

namespace App\Livewire\Training\Lesson;

use App\Models\Lesson;
use App\Models\Course;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class LessonFormModal extends ModalComponent
{
    use LivewireAlert;

    public $course;
    public $lesson;
    public $title, $content, $duration, $order;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['bail', 'required', 'string'],
            'duration' => ['bail', 'required', 'numeric', 'min:0'],
            'order' => ['bail', 'required', 'numeric', 'min:0']
        ];
    }

    public function mount($courseId, $lessonId = null)
    {
        $this->course = Course::find($courseId);
        $this->lesson = Lesson::findOrNew($lessonId);
        if ($this->lesson->id) {
            $this->title = $this->lesson->title;
            $this->content = $this->lesson->content;
            $this->duration = $this->lesson->duration;
            $this->order = $this->lesson->order;
        }
    }

    public function save()
    {
        $this->validate();
        
        $message = $this->lesson->id ? 'Lesson was successfully updated.' : 'Lesson was successfully created.';

        $this->lesson->course_id = $this->course->id; 
        $this->lesson->title = $this->title;
        $this->lesson->content = $this->content;
        $this->lesson->duration = $this->duration; 
        $this->lesson->order = $this->order; 
        $this->lesson->save();

        $this->dispatch('refreshDatatable')->to(LessonDatatable::class);
        $this->dispatch('refresh')->to(LessonDetails::class);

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
        return view('livewire.training.lesson.lesson-form-modal');
    }
}
