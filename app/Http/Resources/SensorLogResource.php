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
      'wind_direction' => $this->wind_direction,
      'wind_speed' => $this->wind_speed,
      'rainfall_rate' => $this->rainfall_rate,
      'soil_moisture' => $this->soil_moisture,
      'temperature' => $this->temperature,
      'humidity' => $this->humidity,
      'pressure' => $this->pressure,
      'lightning_count' => $this->lightning_count,
      'lightning_distance' => $this->lightning_distance
    ];
  }
}
