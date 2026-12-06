<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Events\PostCreated;

class PostController extends Controller
{
    /** GET /api/feed — el muro (Guía 07: feed.load()) */
    public function index(Request $request)
    {
        $posts = Post::with('user')                       // autor (evita N+1)
            ->withCount(['likes', 'comments'])            // likes_count, comments_count
            ->withExists([
                // liked_by_me: ¿el usuario actual dio like a este post?
                'likes as liked_by_me' => fn ($q) => $q->whereKey($request->user()->id),
            ])
            ->latest()
            ->paginate(20);

        // Devuelve { data: [...], links: {...}, meta: {...} }
        return PostResource::collection($posts);
    }

    /** POST /api/posts — publicar (Guía 08: POST /api/posts) */
    public function store(StorePostRequest $request) // reutilizamos el Form Request de la Guía 07
    {
        $datos = $request->validated();

        $post = $request->user()->posts()->create([
            'body'  => $datos['body'],
            'image' => $request->hasFile('image')
                ? $request->file('image')->store('posts', 'public')
                : null,
        ]);

        $post->load('user')->loadCount(['likes', 'comments']);
        // Dispara el evento -> Reverb lo transmite por el canal "feed" (Guía 08).
        PostCreated::dispatch($post);

        // 201 = "creado" (el diagrama de la Guía 08 lo muestra)
        return (new PostResource($post))->response()->setStatusCode(201);
    }

    /** GET /api/posts/{post} — detalle con comentarios (Guía 06: PostPage) */
    public function show(Request $request, Post $post)
    {
        $post->load(['user', 'comments' => fn ($q) => $q->with('user')->latest()])
             ->loadCount(['likes', 'comments']);

        $post->liked_by_me = $post->likes()->whereKey($request->user()->id)->exists();

        return new PostResource($post);
    }
}