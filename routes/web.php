<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Controllers\Api;

/*
|--------------------------------------------------------------------------
| Rutas web de MiniRed
|--------------------------------------------------------------------------
| Todas las rutas aquí reciben el middleware "web" (sesión, cookies, CSRF).
*/

// --- Página de inicio -------------------------------------------------
// El muro (lista de posts) es la portada de la app.
Route::get('/', [PostController::class, 'index'])->name('home');

// --- Autenticación ----------------------------------------------------
// En un proyecto real estas rutas las aporta un starter kit (Breeze/Jetstream).
// Aquí solo dejamos un recordatorio de dónde vivirían.
require __DIR__ . '/auth.php';

// --- Perfil público de usuario ---------------------------------------
// Binding por columna "name": /users/ana carga el User con name = ana.
Route::get('/users/{user:name}', [ProfileController::class, 'show'])
    ->name('profile.show');

/*
| A partir de aquí, TODO requiere estar autenticado.
| Agrupamos con middleware "auth" para no repetirlo en cada ruta.
*/
Route::middleware('auth')->group(function () {

    // --- CRUD de publicaciones (las 7 rutas de recurso) --------------
    // Genera: posts.index, create, store, show, edit, update, destroy.
    Route::resource('posts', PostController::class)
        ->except(['edit', 'update', 'destroy']);

    // Editar y borrar: ADEMÁS de estar logueado, hay que ser el DUEÑO.
    // Encadenamos 'auth' (del grupo) + 'owner'.
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])
        ->middleware('owner')->name('posts.edit');

    Route::put('/posts/{post}', [PostController::class, 'update'])
        ->middleware('owner')->name('posts.update');

    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
        ->middleware('owner')->name('posts.destroy');

    // --- Comentarios: solo crear y borrar ---------------------------
    // Van anidados bajo un post: /posts/{post}/comments
    Route::prefix('posts/{post}')
        ->name('posts.')
        ->controller(CommentController::class)
        ->group(function () {
            Route::post('/comments', 'store')->name('comments.store');
        });

    // Borrar un comentario por su propio id.
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // --- Likes: dar y quitar "me gusta" a un post -------------------
    Route::post('/posts/{post}/like', [LikeController::class, 'store'])
        ->name('posts.like');
    Route::delete('/posts/{post}/like', [LikeController::class, 'destroy'])
        ->name('posts.unlike');

    // --- Seguir / dejar de seguir usuarios --------------------------
    // FollowController es un Single Action Controller (ver Guía 02).
    Route::post('/users/{user}/follow', FollowController::class)
        ->name('users.follow');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])
        ->name('users.unfollow');
    // --- Guía 08: archivos ---------------------------------------------
    // Descarga de la imagen del post.
    Route::get('/posts/{post}/descargar',
        [PostController::class, 'descargarImagenPost'])->name('posts.descargar');

    // Avatar: formulario (vista de la guía 08 mostrada con Route::view, Guía 01 §3.2)
    Route::view('/profile/edit', 'profile.edit')->name('profile.edit');

    // Avatar: procesar la subida.
    Route::put('/perfil/avatar', [ProfileController::class, 'updateAvatar'])
         ->name('profile.avatar');
    
        // --- SPA (Unidad IV, Guía 06) ---------------------------------------
    // routes/web.php — una sola ruta atiende todo lo de /app
    Route::get('/app/{any?}', function (Request $request) {
        // devuelve la cáscara donde Vue monta la interfaz
        return view('spa', [
            // Misma forma que la API: { data: {...} } (la lee el auth store de la Guía 07)
            'user' => (new UserResource($request->user()))->response()->getData(true),
        ]);
    })->where('any', '.*')->name('spa');

        // --- API JSON para la SPA (Unidad IV, Fase A) -----------------------
    // Misma sesión por cookie del login: no hacen falta tokens (Guía 06).
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/feed', [Api\PostController::class, 'index'])->name('feed');
        Route::post('/posts', [Api\PostController::class, 'store'])->name('posts.store');
        Route::get('/posts/{post}', [Api\PostController::class, 'show'])->name('posts.show');
        Route::post('/posts/{post}/like', [Api\LikeController::class, 'toggle'])->name('posts.like');
        Route::post('/posts/{post}/comments', [Api\CommentController::class, 'store'])->name('posts.comments.store');
        Route::get('/users/{user}', [Api\UserController::class, 'show'])->name('users.show');
    });

});