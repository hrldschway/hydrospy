<?php

namespace App\Livewire\Training\Course;

use App\Models\Course;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class CourseDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = Course::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteCourse',
        ];
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Courses Found');
    }

    public function confirmDelete(Course $course)
    {
        $this->alert('warning', 'Delete Course', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This course will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCourse',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['course' => $course->id]
        ]);
    }

    public function deleteCourse($data)
    {
        if ($course = Course::find(Arr::get($data, 'course'))) {
            $course->delete();

            return $this->alert('success', 'Course Deleted', [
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
            Column::make('', 'thumbnail')
                ->format(fn ($value, $row, Column $column) => '
                     <div class="d-flex align-items-center ml-2">
                        <a>
                            ' . ($row->thumbnail ? '
                                <div class="me-3" style="width: 50px; height: 50px; background-image: url(' . $row->thumbnail . '); background-size: cover; background-position: center; border-radius: 50%;"></div>
                            ' : '
                                <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                    <div class="symbol-label fs-5 bg-light-primary text-primary ' . getNameInitials($row->title) . '">
                                        ' . substr($row->title, 0, 1) . '
                                    </div>
                                </div>
                            ') . '
                        </a>
                    </div>
                ')
                ->html(),
            Column::make('Title', 'title')->searchable()->sortable(),
            Column::make('Description', 'description'),
            Column::make('Category', 'category.name')->searchable()->sortable(),
            Column::make('', 'actions')
                ->label(function ($row, Column $column) {
                    return view(
                        'livewire.training.course.course-datatable',
                            ['course' => $row]
                    )->render();
                })->html()
        ];
    }
}
