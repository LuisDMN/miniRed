<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Events\CommentCreated;

class CommentController extends Controller
{
    /** POST /api/posts/{post}/comments — comentar */
    public function store(Request $request, Post $post)
    {
        // Mismas reglas que StoreCommentRequest (Guía 07); el post llega por la URL
        $datos = $request->validate([
            'body' => 'required|string|max:300',
        ]);

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $datos['body'],
        ]);

        $comment->load('user');
        // Avisa en vivo a quien esté viendo este post (canal "posts.{id}").
        CommentCreated::dispatch($comment);

        return (new CommentResource($comment))->response()->setStatusCode(201);
    }
}