<?php

namespace App\Livewire\Training\Lesson;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class LessonDatatable extends DataTableComponent
{
    use LivewireAlert;

    public $course;
    protected $model = Lesson::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteLesson',
        ];
    }

    public function mount($courseId)
    {
        $this->course = Course::find($courseId);
    }

    public function builder(): Builder
    {
        return Lesson::query()->where('course_id', $this->course->id);
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Lessons Found');
    }

    public function confirmDelete(Lesson $lesson)
    {
        $this->alert('warning', 'Delete Lesson', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This lesson will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLesson',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['lesson' => $lesson->id]
        ]);
    }

    public function deleteLesson($data)
    {
        if ($lesson = Lesson::find(Arr::get($data, 'lesson'))) {
            $lesson->delete();

            return $this->alert('success', 'Lesson Deleted', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->hideIf(true),
            Column::make('Title', 'title')->searchable()->sortable(),
            Column::make('Content', 'content'),
            Column::make('Order', 'order')->sortable(),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view(
                        'livewire.training.lesson.lesson-datatable',
                        ['lesson' => $row, 'course' => $this->course]
                    )->render();
                })->html()
        ];
    }
}
