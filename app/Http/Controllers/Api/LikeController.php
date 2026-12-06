<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /** POST /api/posts/{post}/like — dar/quitar like (Guía 04 backend, 8.2: toggle) */
    public function toggle(Request $request, Post $post)
    {
        // toggle(): si existe lo quita, si no existe lo añade
        $request->user()->likedPosts()->toggle($post->id);

        return response()->json([
            'liked_by_me' => $post->likes()->whereKey($request->user()->id)->exists(),
            'likes_count' => $post->likes()->count(),
        ]);
    }
}