<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentReportResource extends JsonResource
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
      'report_type_id' => $this->report_type_id,
      'user' => new UserResource($this->user),
      'street' => $this->street,
      'barangay_id' => $this->barangay_id ? (int) $this->barangay_id : null,
      'city_id' => $this->city_id ? (int) $this->city_id : null,
      'province_id' => $this->province_id ? (int) $this->province_id : null,
      'details' => $this->details,
      'media' => $this->media,
      'status' => $this->status,
      'report_at' => $this->report_at->format('F j, Y h:i:s A'),
      'latitude' => $this->latitude,
      'longitude' => $this->longitude,
      'comments_count' => $this->comments()->count()
    ];
  }
}
