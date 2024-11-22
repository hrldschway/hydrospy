<?php

namespace App\Livewire\Training\Course;

use App\Models\Course;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CourseDetails extends Component
{
    use LivewireAlert;

    public $course;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile'
        ];
    }

    public function mount($courseId)
    {
        $this->course = Course::find($courseId);
    }

    public function confirmDeleteFile(Course $course)
    {
        $this->alert('warning', 'Remove Course Display Photo', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteFile',
            'onDismissed' => '',
            'data' => ['courseId' => $course->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($course = Course::find(Arr::get($data, 'courseId'))) {
            $course->thumbnail = null;
            if ($course->file) {
                $course->file->delete();
            }
            $course->save();

            $this->dispatch('refresh');

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The course display photo has been removed.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.training.course.course-details');
    }
}
