<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// GET: pedir/leer información (mostrar una página)
Route::get('/saludo', function () {
    return '¡Hola, MiniRed!';
});

// Responde solo a GET o POST
Route::match(['get', 'post'], '/buscar', function () {
    return 'Búsqueda en MiniRed';
});

// Responde a CUALQUIER verbo (úsalo con cuidado)
Route::any('/ping', function () {
    return 'pong';
});
// 3.1 Closure (función anónima)
Route::get('/acerca', function () {
    return 'MiniRed es un proyecto educativo.';
});

// 3.2 Devolver una vista directamente
// Route::view(uri, nombre_de_la_vista, datos_opcionales)
Route::view('/bienvenida', 'bienvenida');

Route::view('/creditos', 'creditos', ['anio' => 2026]);

// 4.1 Parámetros obligatorios
Route::get('/posts/{id}', function (string $id) {
    return "Mostrando el post número $id";
});

Route::get('/users/{usuario}/posts/{post}', function ($usuario, $post) {
    return "Post $post del usuario $usuario";
});

// 4.2 Parámetros opcionales
Route::get('/perfil/{nombre?}', function (?string $nombre = 'invitado') {
    return "Perfil de: $nombre";
}); 

// 4.3 Restricciones con where
// El id debe ser solo dígitos
Route::get('/posts/{id}', function (string $id) {
    return "Post $id";
})->where('id', '[0-9]+');

// El nombre de usuario: solo letras y números
/*Route::get('/users/{nombre}', function (string $nombre) {
    return "Usuario $nombre";
})->where('nombre', '[A-Za-z0-9]+');*/

// Atajos (helpers) para los casos comunes
Route::get('/posts/{id}', fn ($id) => "Post $id")
    ->whereNumber('id');          // solo números

/*Route::get('/users/{nombre}', fn ($n) => "User $n")
    ->whereAlpha('nombre');        // solo letras*/

Route::get('/tag/{slug}', fn ($s) => $s)
    ->whereAlphaNumeric('slug');   // letras y números      

// 5.1 Rutas de redirección definidas directamente
Route::redirect('/inicio', '/posts');     // /inicio -> /posts (302)
Route::permanentRedirect('/old', '/posts'); // 301

// 6.1 Grupo con prefix (prefijo de URI)
Route::prefix('admin')->group(function () {
    Route::get('/posts', fn () => 'Admin: posts');   // URL real: /admin/posts
    Route::get('/users', fn () => 'Admin: users');   // URL real: /admin/users
});

// 6.2 Grupo con name (prefijo de nombre)
Route::name('admin.')->group(function () {
    Route::get('/panel', fn () => 'Panel')->name('panel'); // nombre: admin.panel
});

Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create']);
    Route::post('/posts', [PostController::class, 'store']);
});
Route::controller(PostController::class)->group(function () {
    Route::get('/posts', 'index');
    Route::get('/posts/{post}', 'show');
    Route::post('/posts', 'store');
});
Route::middleware('auth')
    ->prefix('posts')
    ->name('posts.')
    ->controller(PostController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });

    // 7.2 Binding por otra columna (no por id)
// Busca el User cuya columna "name" valga el valor de la URL
Route::get('/users/{user:name}', function (User $user) {
    return view('users.show', ['user' => $user]);
});
// /users/ana  -> carga el User con name = "ana"