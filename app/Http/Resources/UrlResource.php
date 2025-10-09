<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UrlResource extends JsonResource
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
            'uuid' => $this->uuid,
            'longUrl' => $this->long_url,
            'linkName' => $this->link_name,
            'shortCode' => $this->short_code,
            'clicks' => $this->clicks,
            'dateCreated' => $this->created_at,
            'dateUpdated' => $this->updated_at
        ];
    }
}
