<?php

namespace App\Livewire\Sensor;

use App\Models\Sensor;
use Livewire\Component;

class Graphs extends Component
{
    public $sensor;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function levelOne()
    {
        return app()->chartjs
            ->name('levelOne')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Water Level 1",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [12, 24, 36, 75, 56, 55, 40],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function levelTwo()
    {
        return app()->chartjs
            ->name('levelTwo')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Water Level 2",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [40, 55, 56, 75, 36, 24, 12],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function levelThree()
    {
        return app()->chartjs
            ->name('levelThree')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Water Level 3",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [63, 24, 60, 78, 36, 45, 20],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function levelFour()
    {
        return app()->chartjs
            ->name('levelFour')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Water Level 4",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [20, 45, 36, 78, 60, 24, 63],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function levelFive()
    {
        return app()->chartjs
            ->name('levelFive')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Water Level 5",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [55, 24, 41, 36, 73, 45, 30],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function levelSix()
    {
        return app()->chartjs
            ->name('levelSix')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Water Level 6",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [30, 45, 73, 36, 41, 24, 55],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function awsOne()
    {
        return app()->chartjs
            ->name('awsOne')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Temperature",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [12, 24, 36, 75, 56, 55, 40],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function awsTwo()
    {
        return app()->chartjs
            ->name('awsTwo')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Wind Direction",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [40, 55, 56, 75, 36, 24, 12],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function awsThree()
    {
        return app()->chartjs
            ->name('awsThree')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Rain Rate",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [63, 24, 60, 78, 36, 45, 20],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function awsFour()
    {
        return app()->chartjs
            ->name('awsFour')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Gust",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [20, 45, 36, 78, 60, 24, 63],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function awsFive()
    {
        return app()->chartjs
            ->name('awsFive')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Heat Index",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [55, 24, 41, 36, 73, 45, 30],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function awsSix()
    {
        return app()->chartjs
            ->name('awsSix')
            ->type('line')
            ->size(['width' => 400, 'height' => 400])
            ->labels(['January', 'February', 'March', 'April', 'May', 'June', 'July'])
            ->datasets([
                [
                    "label" => "Wind Pressure",
                    'backgroundColor' => "rgba(38, 185, 154, 0.31)",
                    'borderColor' => "rgba(38, 185, 154, 0.7)",
                    "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
                    "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
                    "pointHoverBackgroundColor" => "#fff",
                    "pointHoverBorderColor" => "rgba(220,220,220,1)",
                    "data" => [30, 45, 73, 36, 41, 24, 55],
                    "fill" => true,
                ],
            ])
            ->options([]);
    }

    public function render()
    {
        $fewsOne = $this->levelOne();
        $fewsTwo = $this->levelTwo();
        $fewsThree = $this->levelThree();
        $fewsFour = $this->levelFour();
        $fewsFive = $this->levelFive();
        $fewsSix = $this->levelSix();
        $awsOne = $this->awsOne();
        $awsTwo = $this->awsTwo();
        $awsThree = $this->awsThree();
        $awsFour = $this->awsFour();
        $awsFive = $this->awsFive();
        $awsSix = $this->awsSix();

        return view('livewire.sensor.graphs', 
            compact(
                'fewsOne',
                'fewsTwo',
                'fewsThree',
                'fewsFour',
                'fewsFive',
                'fewsSix',
                'awsOne',
                'awsTwo',
                'awsThree',
                'awsFour',
                'awsFive',
                'awsSix'
            )
        );
    }
}
