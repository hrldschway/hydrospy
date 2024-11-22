<?php

namespace App\Livewire\Training\Card\CardOption;

use App\Livewire\Training\Card\CardDetails;
use App\Models\Card;
use App\Models\CardOption;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CardOptionFormModal extends ModalComponent
{
    use LivewireAlert;

    public $card;
    public $cardOption;
    public $title, $isCorrect;
  
    protected function rules()
    {
        return [
            'title' => ['bail', 'required', Rule::unique('card_options', 'title')->ignore($this->cardOption->id)],
            'isCorrect' => ['bail', 'required', 'boolean'],
        ];
    }
  
    public function mount($cardId, $cardOptionId = null)
    {
        $this->card = Card::find($cardId);
        $this->cardOption = CardOption::findOrNew($cardOptionId);
        if ($this->cardOption->id) {
            $this->title = $this->cardOption->title;
            $this->isCorrect = $this->cardOption->is_correct;
        } else {
            $this->isCorrect = false;
        }
    }
  
    public function save()
    {
        $this->validate();
        
        $this->cardOption->id ? 
            'Card option was successfully updated.' :
            'Card option was successfully created.';
            
        $this->cardOption->card_id = $this->card->id;
        $this->cardOption->title = $this->title;
        $this->cardOption->is_correct = $this->isCorrect;

        if ($this->isCorrect) {
            $this->card->cardOptions()->update(['is_correct' => false]);
        }

        $this->cardOption->save();
    
        $this->dispatch('refresh')->to(CardDetails::class);
    
        $this->closeModal();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The card option was successfully rejected.',
        ]);
    }

    public function render()
    {
        return view('livewire.training.card.card-option.card-option-form-modal');
    }
}
