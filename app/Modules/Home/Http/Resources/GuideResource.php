<?php

namespace App\Modules\Home\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuideResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'category' => $this->category,
            'language' => $this->language,
            'published_at' => $this->published_at,
            'is_active' => $this->is_active,
        ];
    }
}
