<?php

namespace App\Livewire\SensorSetting;

use App\Livewire\Sensor\Settings;
use App\Models\SensorSetting;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SensorSettingFormModal extends ModalComponent
{
    use LivewireAlert;

    public $sensorSetting;
    public $title;
    public $column;
    public $setting;

    protected function rules()
    {
        return [
            'setting' => ['bail', 'required', 'numeric']
        ];
    }

    public function messages()
    {
        return [
            'setting.required' => 'The ' . $this->title . ' field is required.',
            'setting.numeric' => 'The ' . $this->title . ' field must be a number.'
        ];
    }

    public function mount($sensorSettingId, $column)
    {
        $this->sensorSetting = SensorSetting::find($sensorSettingId);
        $this->column = $column;

        if ($this->sensorSetting->$column) {
            $this->setting = $this->sensorSetting->$column;
        }

        $lastUnderscorePos = strrpos($column, '_');

        if (substr($column, -3) === '_mm' && ($lastUnderscorePos !== false && strlen($column) - $lastUnderscorePos - 1 === 2)) {
            $string = substr($column, 0, -2);
            $this->title = Str::replace('_', ' ', $string);
        } elseif (substr($column, -4) === '_kph' && ($lastUnderscorePos !== false && strlen($column) - $lastUnderscorePos - 1 === 3)) {
            $string = substr($column, 0, -3);
            $this->title = Str::replace('_', ' ', $string);
        } else {
            $this->title = Str::replace('_', ' ', $column);
        }
    }

    public function save()
    {
        $this->validate();
        
        SensorSetting::updateOrCreate(['id' => $this->sensorSetting->id], [
            $this->column => $this->setting
        ]);

        $this->dispatch('refresh')->to(Settings::class);

        $this->closeModal();
        $this->alert('success', '', 
            [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Updated the ' . $this->title . ' threshold value.',
            ]
        );
    }

    public function render()
    {
        return view('livewire.sensor-setting.sensor-setting-form-modal');
    }
}
