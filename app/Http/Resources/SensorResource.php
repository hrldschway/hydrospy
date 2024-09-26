<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SensorResource extends JsonResource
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
      'code' => $this->code,
      'type' => $this->type,
      'municipality' => $this->city()->select('name')->pluck('name')->first(),
      'address' => $this->address,
      'end_user' => $this->end_user,
      'coordinates' => ($this->latitude && $this->longitude) ? `(` . $this->latitude .  ', ' . $this->longitude . `)` : null,
      'date_installed' => $this->date_installed->format('F j, Y'),
      'warranty' => $this->warranty,
      'features' => $this->features
    ];
  }
}
