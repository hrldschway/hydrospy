<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SensorLogResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @return array<string, mixed>
   */
  public function toArray(Request $request): array
  {
    return [
      'id' => $this->id,
      'message' => $this->message,
      'log_at' => $this->log_at->format('F j, Y H:i A'),
      'water_level' => $this->water_level,
      'wind_direction_degrees' => $this->wind_direction_degrees,
      'wind_direction_label' => $this->wind_direction_label,
      'wind_speed_kph' => $this->wind_speed_kph,
      'wind_speed_label' => $this->wind_speed_label,
      'gust_kph' => $this->gust_kph,
      'rainfall_mm' => $this->rainfall_mm,
      'rainfall_label' => $this->rainfall_label,
      'soil_moisture' => $this->soil_moisture,
      'temperature' => $this->temperature,
      'humidity' => $this->humidity,
      'barometric_pressure' => $this->barometric_pressure,
      'sea_level_pressure' => $this->sea_level_pressure,
      'vapor_pressure' => $this->vapor_pressure,
      'pressure_trend' => $this->pressure_trend,
      'lightning_distance_km' => $this->lightning_distance_km,
      'lightning_event_count' => $this->lignthing_event_count,
      'solar_radiation' => $this->solar_radiation
    ];
  }
}
