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
            'user_id' => $this->user_id,
            'report_type_id' => $this->report_type_id,
            'street' => $this->street,
            'barangay_id' => $this->barangay_id,
            'city_id' => $this->city_id,
            'province_id' => $this->province_id,
            'details' => $this->details,
            'media' => $this->media,
            'status' => $this->status,
            'report_at' => $this->report_at->format('F j, Y h:i:s A'),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude
        ];
    }
}
