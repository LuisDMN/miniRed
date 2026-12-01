{{-- resources/views/components/tarjeta-post.blade.php --}}
@props(['post'])

<article>
    <header>
        {{-- Avatar y nombre del autor --}}
        <img src="{{ $post->user->avatar_url }}" alt="Avatar" width="40" height="40">
        <strong>{{ $post->user->name }}</strong>
        <small>{{ $post->created_at->diffForHumans() }}</small>
    </header>

    {{-- Cuerpo del post. SIEMPRE con {{ }} para evitar XSS --}}
    <p>{{ $post->body }}</p>

    {{-- Imagen opcional del post --}}
        @if ($post->image)
        <img src="{{ Storage::url($post->image) }}"
             alt="Imagen de la publicación" style="max-width:400px;">

        {{-- Enlace para DESCARGAR la imagen --}}
        <a href="{{ route('posts.descargar', $post) }}">Descargar imagen</a>
    @endif

    <footer>
        {{-- likes_count puede venir de withCount('likes') en el controlador --}}
        <span>{{ $post->likes_count ?? $post->likes->count() }} me gusta</span>

        @auth
            {{-- Botón de like/unlike con formulario (toggle) --}}
            <form method="POST" action="/posts/{{ $post->id }}/like" style="display:inline">
                @csrf
                <button type="submit">Me gusta</button>
            </form>
        @endauth

        <a href="/posts/{{ $post->id }}">
            Ver {{ $post->comments_count ?? $post->comments->count() }} comentarios
        </a>
    </footer>
            @auth
            <form action="{{ route('posts.comments.store', $post) }}" method="POST">
                @csrf
                {{-- Campo oculto que indica a qué post pertenece el comentario --}}
                <input type="hidden" name="post_id" value="{{ $post->id }}">

                <input type="text" name="body"
                       value="{{ old('body') }}"
                       placeholder="Escribe un comentario...">

                @error('body')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror

                <button type="submit">Comentar</button>
            </form>
        @endauth
</article>