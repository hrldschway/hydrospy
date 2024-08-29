<?php

namespace App\Livewire\TextMessage;

use App\Models\TextMessage;
use Livewire\Component;

class TextMessageDetails extends Component
{
  public TextMessage $textMessage;

  public function mount($textMessageId)
  {
    $this->textMessage = TextMessage::find($textMessageId);
  }

  public function render()
  {
    return view('livewire.text-message.text-message-details');
  }
}
