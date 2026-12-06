<?php

namespace App\Events;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// PostCreated se transmite por WebSocket en cuanto se dispara.
class PostCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Post $post)
    {
    }

    // Canal PÚBLICO "feed": cualquier usuario conectado lo recibe.
    public function broadcastOn(): Channel
    {
        return new Channel('feed');
    }

    // El cliente escuchará este evento como "PostCreated".
    public function broadcastAs(): string
    {
        return 'PostCreated';
    }

    // Los datos que recibe el cliente: el post, con su autor cargado.
    public function broadcastWith(): array
    {
        return ['post' => (new PostResource($this->post->load('user')))->resolve()];
    }
}