<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SensorLogsDownloadModal extends ModalComponent
{
    use LivewireAlert;

    public $startDate, $endDate;
    public $sensor;

    protected function rules()
    {
        return [
            'startDate' => ['bail', 'required', 'date'],
            'endDate' => ['bail', 'required', 'date']
        ];
    }

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
        $this->startDate = Carbon::parse(now())->subDays(6)->format('Y-m-d');
        $this->endDate = Carbon::parse(now())->format('Y-m-d');
    }

    public function download()
    {
        $this->validate();

        dd(Carbon::parse($this->startDate)->format('Y-m-d'), Carbon::parse($this->endDate)->format('Y-m-d'));
        $start = Carbon::parse($this->startDate)->format('Y-m-d');
        $end = Carbon::parse($this->endDate)->format('Y-m-d');
        $this->closeModal();

        return redirect()->route('sensors.download', [$this->sensor->id, 'start' => $start, 'end' => $end]);
    }

    public function render()
    {
        return view('livewire.sensor.sensor-logs-download-modal');
    }
}
