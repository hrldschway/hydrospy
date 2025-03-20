<?php

namespace App\Services;

use App\Enums\SensorTypeEnum;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\WaterData;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SensorLogService
{
  protected function getSensorByCode(string $sensorCode)
  {
    if ($sensor = Sensor::where('code', $sensorCode)->first()) return $sensor;
    throw new Exception("The sensor code doesn't exist in the records.");
  }

  protected function saveSensorLog(Sensor $sensor, array $sensorLogData)
  {
    // Use default values of 0 if a value is not provided
    $uva_raw = (float) Arr::get($sensorLogData, 'uv.uva', 0);
    $uvb_raw = (float) Arr::get($sensorLogData, 'uv.uvb', 0);
    $uvc_raw = (float) Arr::get($sensorLogData, 'uv.uvc', 0);

    // Conversion factor: 1 µW/cm² = 0.01 W/m²
    $conversionFactor = 0.01;

    // Convert each UV component to W/m²
    $uva_wm2 = $uva_raw * $conversionFactor;
    $uvb_wm2 = $uvb_raw * $conversionFactor;
    $uvc_wm2 = $uvc_raw * $conversionFactor;

    // Calculate total UV irradiance in W/m²
    $total_uv_wm2 = $uva_wm2 + $uvb_wm2 + $uvc_wm2;

    // Define measurement duration in seconds (e.g., 1 hour = 3600 seconds)
    $duration = 3600; // seconds

    // Calculate solar radiation (energy in J/m²) over the given duration
    // (Energy = Power (W/m²) * Time (s))
    $solar_radiation = $total_uv_wm2 * $duration;

    // Sample erythemal weighting factors for each channel (these values are illustrative)
    // Weighting factors convert spectral irradiance to "effective" irradiance (erythemally weighted)
    // Typically, UVC is ignored for UV index calculations because it is largely absorbed by the atmosphere.
    $weight_UVA = 0.0029;
    $weight_UVB = 0.22;
    $weight_UVC = 0; // UVC contribution is usually not considered

    // Calculate the effective (weighted) irradiance for each channel using the correctly cased variables
    $effective_UVA = $uva_wm2 * $weight_UVA;
    $effective_UVB = $uvb_wm2 * $weight_UVB;
    $effective_UVC = $uvc_wm2 * $weight_UVC;

    // Sum the effective irradiance (in W/m²)
    $effective_irradiance = $effective_UVA + $effective_UVB + $effective_UVC;

    // According to the standard, 1 UV Index unit corresponds to 0.025 W/m² of effective (erythemally weighted) UV irradiance.
    $uv_index = $effective_irradiance / 0.025;

    $sensorLog = new SensorLog([
      'sensor_id' => $sensor->id,
      'message'     => json_encode($sensorLogData),
      'water_level' => null,
      'wind_direction_degrees' => Arr::get($sensorLogData, 'wind.direction_deg'),
      'wind_direction_label' => Arr::get($sensorLogData, 'wind.direction_cardinal'),
      'wind_speed_kph' => Arr::get($sensorLogData, 'wind.speed_current_kph'),
      'wind_speed_label' => $this->getWindSpeedLabel(Arr::get($sensorLogData, 'wind.speed_current_kph')),
      'gust_kph' => Arr::get($sensorLogData, 'wind.gust_max_kph'),
      'rainfall_mm' => Arr::get($sensorLogData, 'rain.mm'),
      'rainfall_label' => Arr::get($sensorLogData, 'rain.label'),
      'precipitation_percentage' => null,
      'precipitation_rate_mm_per_hour' => null,
      'soil_moisture' => Arr::get($sensorLogData, 'soil.moisture_percent'),
      'temperature' => Arr::get($sensorLogData, 'environment.temperature_C'),
      'humidity' => Arr::get($sensorLogData, 'environment.humidity_percent'),
      'barometric_pressure' => Arr::get($sensorLogData, 'pressure.barometric_hPa'),
      'sea_level_pressure' => Arr::get($sensorLogData, 'pressure.sea_level_hPa'),
      'vapor_pressure' => Arr::get($sensorLogData, 'pressure.vapor_hPa'),
      'lightning_distance_km' => null,
      'lightning_event_count' => null,
      'solar_radiation' => $solar_radiation,
      'irradiance_wm2' => $effective_irradiance,
      'uv_index' => $uv_index,
      'uva' => $uva_wm2,
      'uvb' => $uvb_wm2,
      'heat_index' => Arr::get($sensorLogData, 'environment.heat_index_C'),
      'log_at' => Arr::get($sensorLogData, 'config.datetime'),
    ]);
    $sensorLog->save();

    if ($sensor->type === SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM) {
      $waterData = new WaterData([
        'sensor_log_id' => $sensorLog->id,
        'level_one' => Arr::get($sensorLogData, 'water.levels.one'),
        'level_two' => Arr::get($sensorLogData, 'water.levels.two'),
        'level_three' => Arr::get($sensorLogData, 'water.levels.three'),
        'level_four' => Arr::get($sensorLogData, 'water.levels.four'),
        'level_five' => Arr::get($sensorLogData, 'water.levels.five'),
        'level_six' => Arr::get($sensorLogData, 'water.levels.six'),
      ]);
      $waterData->save();
    }
    return $sensorLog;
  }

  protected function getWindSpeedLabel($windSpeed)
  {
    if ($windSpeed < 1) {
      return "Calm";
    } elseif ($windSpeed <= 5) {
      return "Light Air";
    } elseif ($windSpeed <= 11) {
      return "Light Breeze";
    } elseif ($windSpeed <= 19) {
      return "Gentle Breeze";
    } elseif ($windSpeed <= 28) {
      return "Moderate Breeze";
    } elseif ($windSpeed <= 38) {
      return "Fresh Breeze";
    } elseif ($windSpeed <= 49) {
      return "Strong Breeze";
    } elseif ($windSpeed <= 61) {
      return "Near Gale";
    } elseif ($windSpeed <= 74) {
      return "Gale";
    } elseif ($windSpeed <= 88) {
      return "Severe Gale";
    } elseif ($windSpeed <= 102) {
      return "Storm";
    } elseif ($windSpeed <= 117) {
      return "Violent Storm";
    } else {
      return "Hurricane Force";
    }
  }

  public function processAndStore(array $sensorLogData)
  {
    try {
      DB::beginTransaction();
      $sensor = $this->getSensorByCode(Arr::get($sensorLogData, 'code', Arr::get($sensorLogData, 'config.code')));
      $sensorLog = $this->saveSensorLog($sensor, $sensorLogData);
      DB::commit();
      return $sensorLog;
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }
}
