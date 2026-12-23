<?php

namespace App\Modules\Category\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryWaveResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Example:
            'id' => $this->id,
            'title' => $this->title,
            // 'description' => $this->description,
            // 'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
