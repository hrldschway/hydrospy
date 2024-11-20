<?php

namespace App\Livewire\Training\Category;

use App\Models\Category;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;

class CategoryDatatable extends DataTableComponent
{
    use LivewireAlert;

    protected $model = Category::class;

    protected function getListeners()
    {
        return [
            'refreshDatatable' => '$refresh',
            'deleteCategory',
        ];
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(1000);
        $this->setEmptyMessage('No Categories Found');
    }

    public function confirmDelete(Category $category)
    {
        $this->alert('warning', 'Delete Category', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'This category will be removed from your list.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCategory',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['category' => $category->id]
        ]);
    }

    public function deleteCategory($data)
    {
        if ($category = Category::find(Arr::get($data, 'category'))) {
            $category->delete();

            return $this->alert('success', 'Category Deleted', [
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
            Column::make('Name', 'name')->searchable()->sortable(),
            Column::make('Description', 'description'),
            Column::make('')
                ->label(function ($row, Column $column) {
                    return view(
                        'livewire.training.category.category-datatable',
                            ['category' => $row]
                    )->render();
                })->html()
        ];
    }
}
