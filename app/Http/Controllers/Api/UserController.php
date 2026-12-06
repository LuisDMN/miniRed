<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** GET /api/users/{user} — perfil (Guía 06: ProfilePage en /users/:id) */
    public function show(Request $request, User $user)
    {
        $posts = $user->posts()
            ->with('user')
            ->withCount(['likes', 'comments'])
            ->withExists([
                'likes as liked_by_me' => fn ($q) => $q->whereKey($request->user()->id),
            ])
            ->latest()
            ->get();

        return response()->json([
            'data' => [
                'user'            => new UserResource($user),
                'posts'           => PostResource::collection($posts),
                'followers_count' => $user->followers()->count(),
                'following_count' => $user->following()->count(),
            ],
        ]);
    }
}