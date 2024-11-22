<?php

namespace App\Livewire\Training\Card;

use App\Enums\CardType;
use App\Models\Card;
use App\Models\CardOption;
use App\Models\CardQuestion;
use App\Models\Lesson;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CardDetails extends Component
{
    use LivewireAlert;

    public $lesson;
    public $card;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteCardOption',
            'updateCorrect',
            'displayCard',
            'hideCard'
        ];
    }

    public function mount($lessonId, $cardId)
    {
        $this->lesson = Lesson::find($lessonId);
        $this->card = Card::find($cardId);
    }

    public function delete(CardOption $cardOption) 
    {
        $this->alert('warning', 'Delete Card Option', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCardOption',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['cardOption' => $cardOption->id]
        ]);
    }

    public function deleteCardOption($data)
    {
        if ($cardOption = CardOption::find(Arr::get($data, 'cardOption'))) {
            $cardOption->delete();

            return $this->alert('success', 'Card option was successfully deleted', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function update(CardOption $cardOption) 
    {
        $this->alert('warning', 'Mark as Correct Option', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to mark this option as correct?',
            'showConfirmButton' => true,
            'onConfirmed' => 'updateCorrect',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['cardOption' => $cardOption->id]
        ]);
    }

    public function updateCorrect($data)
    {
        if ($cardOption = CardOption::find(Arr::get($data, 'cardOption'))) {
            $cardOption->is_correct = true;
            $cardOption->save();

            $this->card->cardOptions()->where('id', '!=', $cardOption->id)->update(['is_correct' => false]);

            return $this->alert('success', 'Card option was successfully marked as correct', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function display(Card $card) 
    {
        $this->alert('warning', 'Display Card', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to display this card to the app?',
            'showConfirmButton' => true,
            'onConfirmed' => 'displayCard',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['card' => $card->id]
        ]);
    }

    public function displayCard($data)
    {
        if ($card = Card::find(Arr::get($data, 'card'))) {
            $card->is_visible = true;

            if (!$card->cardQuestion && $card->type == CardType::CARD_QUESTION) {
                $cardQuestion = new CardQuestion();
                $cardQuestion->card_id = $card->id;
                $cardQuestion->save();
            }

            $card->save();
            
            $this->dispatch('refresh');

            return $this->alert('success', 'The card was successfully displayed to the app.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function hide(Card $card) 
    {
        $this->alert('warning', 'Hide Card', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Are you sure you want to hide this card from the app?',
            'showConfirmButton' => true,
            'onConfirmed' => 'hideCard',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['card' => $card->id]
        ]);
    }

    public function hideCard($data)
    {
        if ($card = Card::find(Arr::get($data, 'card'))) {
            $card->is_visible = false;
            $card->save();

            $this->dispatch('refresh');

            return $this->alert('success', 'The card was successfully hidden from the app.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
            ]);
        }
    }

    public function render()
    {
        $cardOptions = CardOption::where('card_id', $this->card->id)->get();

        return view('livewire.training.card.card-details', 
            compact('cardOptions'));
    }
}
