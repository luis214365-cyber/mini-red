<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'body'           => $this->body,
            'image_url'      => $this->image ? asset('storage/' . $this->image) : null,
            'created_at'     => $this->created_at->toIso8601String(),
            'author'         => (new UserResource($this->user))->resolve($request),
            'likes_count'    => (int) ($this->likes_count ?? 0),
            'comments_count' => (int) ($this->comments_count ?? 0),
            'liked_by_me'    => (bool) ($this->liked_by_me ?? false),
        ];
    }
}
