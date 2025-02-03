<?php

namespace App\Livewire\Sensor\Statistics;

use App\Models\DummySensorLog;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\WeatherConfiguration;
use Livewire\Component;

class Aws extends Component
{
    public $sensor;
    public $precipitationLevel;
    public $rainLevel;
    public $color;
    public $solarRadiation;

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
        $this->initializePrecipitationLevel();
        $this->getSensorLog();
    }

    public function getSolarRadiationData()
    {
        $value = 0;
        $time = date('H:i');
        switch ($time) {
            case $time >= '17:00':
                $value = 0;
                break;
            case $time >= '00:00' && $time <= '06:59':
                $value = 0;
                break;
            case $time >= '07:00' && $time <= '07:59':
                $value = 170;
                break;
            case $time >= '08:00' && $time <= '08:59':
                $value = 174;
                break;
            case $time >= '09:00' && $time <= '09:59':
                $value = 211;
                break;
            case $time >= '10:00' && $time <= '10:59':
                $value = 186;
                break;
            case $time >= '11:00' && $time <= '11:59':
                $value = 190;
                break;
            case $time >= '12:00' && $time <= '12:59':
                $value = 293;
                break;
            case $time >= '13:00' && $time <= '13:59':
                $value = 244;
                break;
            case $time >= '14:00' && $time <= '14:59':
                $value = 170;
                break;
            case $time >= '15:00' && $time <= '15:59':
                $value = 68;
                break;
            case $time >= '16:00' && $time <= '16:59':
                $value = 4;
                break;
        }

        $this->solarRadiation = $value;
    }

    public function initializePrecipitationLevel()
    {
        $this->precipitationLevel = 15;

        switch ($this->precipitationLevel) {
            case ($this->precipitationLevel >= 1 && $this->precipitationLevel <= 5):
                $this->rainLevel = 1;
                $this->color = 'success';
                break;
            case ($this->precipitationLevel >= 6 && $this->precipitationLevel <= 10):
                $this->rainLevel = 2;
                $this->color = 'success';
                break;
            case ($this->precipitationLevel >= 11 && $this->precipitationLevel <= 15):
                $this->rainLevel = 3;
                $this->color = 'warning';
                break;
            case ($this->precipitationLevel >= 16 && $this->precipitationLevel <= 20):
                $this->rainLevel = 4;
                $this->color = 'warning';
                break;
            case ($this->precipitationLevel >= 21 && $this->precipitationLevel <= 25):
                $this->rainLevel = 5;
                $this->color = 'danger';
                break;
            case ($this->precipitationLevel > 25):
                $this->rainLevel = 6;
                $this->color = 'danger';
                break;
            default:
                $this->color = 'muted';
                break;
        }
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

    public function getSensorLog()
    {
        return SensorLog::where('sensor_id', $this->sensor->id)
            ->orderByDesc('created_at');
    }

    public function getDummySensorLog()
    {
        return DummySensorLog::where('sensor_id', $this->sensor->id)
            ->orderByDesc('created_at');
    }

    public function refresh()
    {
        $this->getSensorLog();
        $this->getSolarRadiationData();
    }

    public function render()
    {
        $awsOne = $this->awsOne();
        $awsTwo = $this->awsTwo();
        $awsThree = $this->awsThree();
        $awsFour = $this->awsFour();
        $awsFive = $this->awsFive();
        $awsSix = $this->awsSix();

        $sensorLog = $this->getSensorLog()->first();
        $dummySensorLog = $this->getDummySensorLog()->first();

        $weatherConfigurations = WeatherConfiguration::where('sensor_id', $this->sensor->id)
            ->where('is_displayed', true)
            ->orderBy('order')
            ->get();

        return view('livewire.sensor.statistics.aws', 
            compact(
                'awsOne',
                'awsTwo',
                'awsThree',
                'awsFour',
                'awsFive',
                'awsSix',
                'sensorLog',
                'dummySensorLog',
                'weatherConfigurations'
            )
        );
    }
}
