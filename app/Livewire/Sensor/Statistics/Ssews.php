<?php

namespace App\Livewire\Sensor\Statistics;

use App\Models\Sensor;
use Livewire\Component;

class Ssews extends Component
{
    public $sensor;
    public $waterLevel;
    public $color;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
        $this->initializeWaterLevel();
    }

    public function ssewsChart()
    {
        $timeLabels = ['12AM', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12PM', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '11:59PM'];

        return app()->chartjs
            ->name('ssewsChart')
            ->type('line')
            ->size(['width' => 400, 'height' => 350])
            ->labels($timeLabels)
            ->datasets([
                [
                    "label" => "Water Level",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [3, 1, 5, 6, 2, 3, 4, 2, 5, 2, 1, 4, 6, 5, 2, 3, 4, 1, 3, 6, 1, 2, 3, 4, 2],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function initializeWaterLevel()
    {
        $this->waterLevel = 2;

        switch ($this->waterLevel) {
            case 1:
            case 2:
                $this->color = 'success';
                break;
            case 3:
            case 4:
                $this->color = 'warning';
                break;
            case 5:
            case 6:
                $this->color = 'danger';
                break;
            default:
                $this->color = 'muted';
                break;
        }
    }

    public function render()
    {
        $ssewsChart = $this->ssewsChart();

        return view('livewire.sensor.statistics.ssews', 
            compact('ssewsChart'));
    }
}
