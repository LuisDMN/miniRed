<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * GET /posts
     * Muestra el muro: todos los posts, del más nuevo al más antiguo.
     */
    public function index(): View
    {
        // with(['user', 'comments']) evita el problema N+1 (carga ansiosa).
        // withCount('likes') añade un campo likes_count a cada post.
        $posts = Post::with(['user', 'comments'])
            ->withCount('likes')
            ->latest()           // ordena por created_at descendente
            ->paginate(10);      // paginación de 10 en 10

        return view('posts.index', ['posts' => $posts]);
    }

    /**
     * GET /posts/create
     * Muestra el formulario para crear una publicación. No guarda nada.
     */
    public function create(): View
    {
        return view('posts.create');
    }

    /**
     * POST /posts
     * Valida los datos y guarda el nuevo post del usuario autenticado.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validación: si falla, Laravel vuelve atrás con los errores.
        $datos = $request->validate([
            'body'  => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'], // máx. 2 MB
        ]);

        // 2. Si subieron imagen, la guardamos y nos quedamos con su ruta.
        if ($request->hasFile('image')) {
            $datos['image'] = $request->file('image')->store('posts', 'public');
        }

        // 3. Creamos el post asociado al usuario logueado.
        //    La relación posts() asigna user_id automáticamente.
        $request->user()->posts()->create($datos);

        // 4. Patrón PRG: redirigimos con mensaje de éxito.
        return redirect()->route('posts.index')
            ->with('ok', 'Publicación creada con éxito.');
    }

    /**
     * GET /posts/{post}
     * Muestra un post concreto con sus comentarios y autores.
     * $post se inyecta por Route Model Binding (ya cargado).
     */
    public function show(Post $post): View
    {
        $post->load(['user', 'comments.user'])
             ->loadCount('likes');

        return view('posts.show', ['post' => $post]);
    }

    /**
     * GET /posts/{post}/edit
     * Muestra el formulario de edición con los datos actuales.
     */
    public function edit(Post $post): View
    {
        // Solo el autor puede editar. authorize() usa una Policy.
        $this->authorize('update', $post);

        return view('posts.edit', ['post' => $post]);
    }

    /**
     * PUT/PATCH /posts/{post}
     * Valida y actualiza un post existente.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post); // seguridad: solo el autor

        $datos = $request->validate([
            'body'  => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        // Reemplazar imagen: borramos la anterior si llega una nueva.
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $datos['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($datos);

        return redirect()->route('posts.show', $post)
            ->with('ok', 'Publicación actualizada.');
    }

    /**
     * DELETE /posts/{post}
     * Elimina el post (y su imagen del disco, si tenía).
     */
    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post); // solo el autor

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('ok', 'Publicación eliminada.');
    }
}