<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'body'           => $this->body,
            // La BD guarda la ruta; al frontend le mandamos la URL (Guía 08 del backend)
            'image_url'      => $this->image ? Storage::url($this->image) : null,
            'created_at'     => $this->created_at?->toIso8601String(),
            'created_human'  => $this->created_at?->diffForHumans(), // "hace 5 minutos"
            // Las guías del frontend usan post.author (PostCard: post.author?.name)
            'author'         => new UserResource($this->whenLoaded('user')),
            'likes_count'    => $this->likes_count ?? 0,
            'comments_count' => $this->comments_count ?? 0,
            // PostCard: <LikeButton :liked="post.liked_by_me" />
            'liked_by_me'    => (bool) ($this->liked_by_me ?? false),
            'comments'       => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}