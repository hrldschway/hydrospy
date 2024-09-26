<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class AdvisoryResource extends JsonResource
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
      'title' => $this->title,
      'details' => $request->route()->getName() === 'advisories.show' ? $this->details : Str::words(trim(preg_replace('/\s{2,}/', ' ', Str::of($this->details)->stripTags())), 7),
      'date_published' => $this->date_published->format('F j, Y H:i:s A'),
      'files' => $this->files()->select('url')->get()
    ];
  }
}
