<?php

namespace App\Livewire\Sensor;

use App\Enums\WeatherParameterType;
use App\Models\Sensor;
use App\Models\WeatherConfiguration;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Configurations extends Component
{
    use LivewireAlert;

    public $sensor;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'check',
            'uncheck'
        ];
    }

    public function mount($sensorId)
    {
        $this->sensor = Sensor::find($sensorId);
    }

    public function generate($sensorId)
    {
        $weatherParameterTypes = WeatherParameterType::getValues();
        $order = 1;

        foreach ($weatherParameterTypes as $weatherParameterType) {
            $weatherConfiguration = new WeatherConfiguration();
            $weatherConfiguration->sensor_id = $sensorId;
            $weatherConfiguration->name = $weatherParameterType;    
            $weatherConfiguration->is_displayed = !in_array($weatherParameterType, [
                WeatherParameterType::WATER_LEVEL,
                WeatherParameterType::UV_INDEX,
                WeatherParameterType::SOLAR_IRRADIANCE,
            ]);
            $weatherConfiguration->order = $order;
            $weatherConfiguration->save();

            $order++;
        }
    }

    public function check(WeatherConfiguration $weatherConfiguration, $sensorId)
    {
        $weatherConfiguration->is_displayed = true;
        $weatherConfiguration->sensor_id = $sensorId;
        $weatherConfiguration->save();
    }

    public function uncheck(WeatherConfiguration $weatherConfiguration, $sensorId)
    {
        $weatherConfiguration->is_displayed = false;
        $weatherConfiguration->sensor_id = $sensorId;
        $weatherConfiguration->save();
    }

    public function moveUp(WeatherConfiguration $weatherConfiguration, $sensorId)
    {
        if ($upperWeatherConfiguration = WeatherConfiguration::where('order', $weatherConfiguration->order - 1)->first()) {
            $currentWeatherConfigurationOrder = $weatherConfiguration->order;
            $weatherConfiguration->order = $currentWeatherConfigurationOrder - 1;
            $weatherConfiguration->sensor_id = $sensorId;
            $weatherConfiguration->save();

            $upperWeatherConfiguration->order = $currentWeatherConfigurationOrder;
            $upperWeatherConfiguration->save();
        }
    }

    public function moveDown(WeatherConfiguration $weatherConfiguration, $sensorId)
    {
        if ($upperWeatherConfiguration = WeatherConfiguration::where('order', $weatherConfiguration->order + 1)->first()) {
            $currentWeatherConfigurationOrder = $weatherConfiguration->order;
            $weatherConfiguration->order = $currentWeatherConfigurationOrder + 1;
            $weatherConfiguration->sensor_id = $sensorId;
            $weatherConfiguration->save();

            $upperWeatherConfiguration->order = $currentWeatherConfigurationOrder;
            $upperWeatherConfiguration->save();
        }
    }

    public function default($sensorId)
    {
        WeatherConfiguration::where('sensor_id', $sensorId)->delete();
        $weatherParameterTypes = WeatherParameterType::getValues();
        $order = 1;
        foreach ($weatherParameterTypes as $weatherParameterType) {
            $weatherConfiguration = new WeatherConfiguration();
            $weatherConfiguration->sensor_id = $sensorId;
            $weatherConfiguration->name = $weatherParameterType;
            $weatherConfiguration->is_displayed = !in_array($weatherParameterType, [
                WeatherParameterType::WATER_LEVEL,
                WeatherParameterType::UV_INDEX,
                WeatherParameterType::SOLAR_IRRADIANCE,
            ]);
            $weatherConfiguration->order = $order;
            $weatherConfiguration->save();

            $order++;
        }
    }

    public function render()
    {
        $weatherConfigurations = WeatherConfiguration::where('sensor_id', $this->sensor->id)
            ->orderBy('order')
            ->get();

        return view('livewire.sensor.configurations', 
            compact('weatherConfigurations'));
    }
}
