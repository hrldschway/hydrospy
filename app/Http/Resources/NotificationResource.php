<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class NotificationResource extends JsonResource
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
      'title' => $this->title,
      'message' => $this->message,
      'data' => json_decode($this->data),
      'schedule_at' => $this->schedule_at ? Carbon::parse($this->schedule_at)->format('F j, Y H:i:s A') : null
    ];
  }
}
