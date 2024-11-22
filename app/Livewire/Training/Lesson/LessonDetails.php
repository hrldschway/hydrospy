<?php

namespace App\Livewire\Training\Lesson;

use App\Models\Lesson;
use Illuminate\Support\Arr;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;
class LessonDetails extends Component
{
    use LivewireAlert;

    public $lesson;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteFile'
        ];
    }

    public function mount($lessonId)
    {
        $this->lesson = Lesson::find($lessonId);
    }

    public function confirmDeleteFile(Lesson $lesson)
    {
        $this->alert('warning', 'Remove Lesson Media File', [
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
            'data' => ['lessonId' => $lesson->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($lesson = Lesson::find(Arr::get($data, 'lessonId'))) {
            $lesson->media = null;
            if ($lesson->file) {
                $lesson->file->delete();
            }
            $lesson->save();

            $this->dispatch('refresh');

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The lesson media file has been removed.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.training.lesson.lesson-details');
    }
}
