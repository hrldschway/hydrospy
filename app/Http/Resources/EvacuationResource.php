<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvacuationResource extends JsonResource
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
      'name' => $this->name,
      'capacity' => $this->capacity,
      'photo_url' => $this->photo_url,
      'amenities' => $this->amenities->pluck('name'),
      'address' => $this->address,
      'latitude' => $this->latitude ? (float) $this->latitude : null,
      'longitude' => $this->longitude ? (float) $this->longitude : null
    ];
  }
}
