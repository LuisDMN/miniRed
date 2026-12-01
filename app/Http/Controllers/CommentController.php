<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request)
    {
        $datos = $request->validated();

        Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $datos['post_id'],
            'body'    => $datos['body'],
        ]);

        // Volvemos a la página anterior (donde está el post).
        return back()->with('status', 'Comentario publicado.');
    }
}