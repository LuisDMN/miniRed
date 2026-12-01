<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePostRequest;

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
       /**
     * POST /posts
     * Guía 07: la validación vive ahora en StorePostRequest.
     */
        /**
     * POST /posts
     * Guía 07 (StorePostRequest) + Guía 08 (subida de imagen).
     */
    public function store(StorePostRequest $request)
    {
        // 1) Validación: la hace StorePostRequest (texto + imagen opcional).
        $datos = $request->validated();

        // 2) Si subió imagen, la guardamos y tomamos su ruta.
        $rutaImagen = null;
        if ($request->hasFile('image')) {
            $rutaImagen = $request->file('image')->store('posts', 'public');
        }

        // 3) Creamos el post con la ruta (o null si no hubo imagen).
        Post::create([
            'user_id' => auth()->id(),
            'body'    => $datos['body'],
            'image'   => $rutaImagen,
        ]);

        return redirect()->route('posts.index')
                         ->with('status', 'Publicación creada.');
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
        // Borra el post y su imagen asociada.
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('status', 'Publicación eliminada.');
    }

    // Descarga la imagen del post (fuerza descarga).
    public function descargarImagenPost(Post $post)
    {
        // Si el post no tiene imagen, devolvemos 404.
        abort_unless($post->image, 404, 'Este post no tiene imagen.');

        return Storage::disk('public')->download(
            $post->image,
            'minired-post-' . $post->id . '.jpg'
        );
    }
}