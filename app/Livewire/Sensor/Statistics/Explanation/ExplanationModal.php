<?php

namespace App\Livewire\Sensor\Statistics\Explanation;

use LivewireUI\Modal\ModalComponent;

class ExplanationModal extends ModalComponent
{
    public $modalTitle;
    public $maxWidth = '4xl';

    public function mount($title, $maxWidth)
    {
        $this->modalTitle = $title;
        $this->maxWidth = $maxWidth;
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function render()
    {
        return view('livewire.sensor.statistics.explanation.explanation-modal');
    }
}
