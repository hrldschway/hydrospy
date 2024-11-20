<?php

namespace App\Livewire\Training\Category;

use App\Models\Category;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CategoryFormModal extends ModalComponent
{
    use LivewireAlert;

    public $category;
    public $name, $description;
  
    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'description' => ['bail', 'required'],
        ];
    }
  
    public function mount($categoryId = null)
    {
        $this->category = Category::findOrNew($categoryId);
        if ($this->category->id) {
            $this->name = $this->category->name;
            $this->description = $this->category->description;
        }
    }
  
    public function save()
    {
        $this->validate();
        
        $this->category->id ? 
            'Category was successfully updated.' :
            'Category was successfully created.';
            
        $this->category->name = $this->name;
        $this->category->description = $this->description;
        $this->category->save();
    
        $this->dispatch('refreshDatatable')->to(CategoryDatatable::class);
    
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The category was successfully rejected.',
        ]);
    }

    public function render()
    {
        return view('livewire.training.category.category-form-modal');
    }
}
