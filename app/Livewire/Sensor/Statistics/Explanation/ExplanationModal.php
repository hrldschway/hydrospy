<?php

namespace App\Livewire\Sensor\Statistics\Explanation;

use LivewireUI\Modal\ModalComponent;

class ExplanationModal extends ModalComponent
{
    public $modalTitle;

    public function mount($title)
    {
        $this->modalTitle = $title;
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
