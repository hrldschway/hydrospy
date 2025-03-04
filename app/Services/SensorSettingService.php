<?php

namespace App\Services;

use App\Enums\WeatherParameterType;
use App\Models\Sensor;
use Illuminate\Support\Collection;

class SensorSettingService
{
  /**
   * Retrieves the names of displayed weather configurations for a given sensor.
   *
   * @param Sensor $sensor The sensor to retrieve configurations for.
   * @return Collection A collection of displayed weather configuration names.
   */
  protected function getDisplayedWeatherConfiguration(Sensor $sensor): Collection
  {
    return $sensor->weatherConfigurations()
      ->select('name')
      ->where('is_displayed', true)
      ->whereIn('name', WeatherParameterType::getValues())
      ->orderBy('order')
      ->get()
      ->pluck('name');
  }

  /**
   * Retrieves sensor settings data formatted for display.
   *
   * @param Sensor $sensor The sensor to retrieve settings for.
   * @return Collection A collection of formatted sensor settings data.
   * @throws \Exception If sensor settings are not yet generated.
   */
  public function getSensorSettingsData(Sensor $sensor): Collection
  {
    // Get the list of weather parameters that should be displayed.
    $displayedWeatherParameters = $this->getDisplayedWeatherConfiguration($sensor);

    // Retrieve the sensor's settings.
    $sensorSettings = $sensor->sensorSetting()->first();

    // Check if settings exist; if not, inform the user.
    if (!$sensorSettings) {
      throw new \Exception('Sensor settings have not been generated. Please generate them first.');
    }

    // Define how each weather parameter maps to its setting and unit.
    $weatherParameterMapping = [
      WeatherParameterType::WATER_LEVEL => ['water_level', null],
      WeatherParameterType::RAINFALL => ['rainfall_mm', 'mm'],
      WeatherParameterType::PRECIPITATION => ['precipitation_percentage', '%'],
      WeatherParameterType::WIND_DIRECTION => ['wind_direction_degrees', '°'],
      WeatherParameterType::WIND_SPEED => ['wind_speed_kph', 'kph'],
      WeatherParameterType::WIND_GUST => ['gust_kph', null],
      WeatherParameterType::TEMPERATURE => ['temperature', '°C'],
      WeatherParameterType::HUMIDITY => ['humidity', '%'],
      WeatherParameterType::HEAT_INDEX => ['heat_index', '°C'],
      WeatherParameterType::SOLAR_RADIATION => ['solar_radiation', 'W/m²'],
      WeatherParameterType::SOLAR_IRRADIANCE => ['irradiance_wm2', 'W/m²'],
      WeatherParameterType::SOIL_MOISTURE => ['soil_moisture', '%'],
      WeatherParameterType::BAROMETRIC_PRESSURE => ['barometric_pressure', 'hPa'],
      WeatherParameterType::SEA_LEVEL_PRESSURE => ['sea_level_pressure', 'hPa'],
      WeatherParameterType::VAPOR_PRESSURE => ['vapor_pressure', 'hPa'],
      WeatherParameterType::LIGHTNING_DISTANCE => ['lightning_distance', 'km'],
      WeatherParameterType::LIGHTNING_EVENT_COUNT => ['lightning_event_count', null],
      WeatherParameterType::UV_INDEX => ['uv_index', null],
    ];

    // Transform the weather parameters into display-ready data.
    return $displayedWeatherParameters->map(function ($parameterName) use ($sensorSettings, $weatherParameterMapping) {
      // Retrieve the setting information for this parameter.
      $settingInfo = $weatherParameterMapping[$parameterName];

      // Construct the display data for this parameter.
      return (object) [
        'label' => $parameterName,
        'column' => $settingInfo[0],
        'value' => formatWeatherData($sensorSettings->{$settingInfo[0]}),
        'measurement' => $settingInfo[1],
      ];
    });
  }
}
