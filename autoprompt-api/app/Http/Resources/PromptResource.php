<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromptResource extends JsonResource {
    public function toArray(Request $reques): array {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'kategori' => $this->kategori,
            'tags' => $this->tags,
            'is_favorite' => $this->is_favorite,
            'usage_count' => $this->usage_count,
            'created_at' => $this->created_at,
        ];
    }
}