<?php

namespace App\Livewire\Training\Course;

use App\Enums\CourseLevel;
use App\Models\Course;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CourseFormModal extends ModalComponent
{
    use LivewireAlert;

    public $course;
    public $title, $description, $selectedCategory, $level;
    public $selectedCategoryLabel;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required', 'string', 'max:255'],
            'description' => ['bail', 'required', 'string'],
            'selectedCategory' => ['bail', 'required', 'exists:categories,id'],
            'level' => ['bail', 'required', 'string'],
        ];
    }

    public function mount($courseId = null)
    {
        $this->course = Course::findOrNew($courseId);
        if ($this->course->id) {
            $this->title = $this->course->title;
            $this->description = $this->course->description;
            $this->level = $this->course->level;
            $this->selectedCategory = $this->course->category_id;
            $this->selectedCategoryLabel = $this->course->category->name;
        }
    }

    public function save()
    {
        $this->validate();

        $message = $this->course->id ? 
            'Course was successfully updated.' : 
            'Course was successfully created.';

        $this->course->title = $this->title;
        $this->course->description = $this->description;
        $this->course->category_id = $this->selectedCategory;
        $this->course->level = $this->level;
        $this->course->save();

        $this->dispatch('refreshDatatable')->to(CourseDatatable::class);
        $this->dispatch('refresh')->to(CourseDetails::class);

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
        $courseLevels = CourseLevel::getValues();

        return view('livewire.training.course.course-form-modal', 
            compact('courseLevels'));
    }
}
