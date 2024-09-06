<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvisoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $details = $this->details;
        $words = explode(" ", $details);
        $results = array_slice($words, 0, 4);
        $firstFourWords = implode(" ", $results);

        return [
            'user_id' => $this->user_id,
            'title' => $this->title,
            'details' => $request->route()->getName() === 'advisories.show' ? $this->details : $firstFourWords,
            'date_published' => $this->date_published,
            'files' => $this->files()->select('url')->get()
        ];
    }
}
