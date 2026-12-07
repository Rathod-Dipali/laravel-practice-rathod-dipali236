<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,

            'image' => $this->image
                ? asset('storage/'.$this->image)
                : null,

            'author' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                ];
            }),

            'comments_count' => $this->comments_count,

            'created_at' => $this->created_at?->format('d-m-Y H:i:s'),
        ];
    }
}
