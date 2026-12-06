# MiniRed — Desarrollo Web Orientado a IA · 702-B

Red social sencilla hecha con **Laravel 13**, en dos partes:

- **Unidad III (backend con Blade):** rutas, controladores, vistas, modelos/migraciones,
  autenticación manual, middleware, validación con Form Requests y carga/descarga de archivos.
- **Unidad IV (frontend SPA):** Vue 3 con Composition API, Vue Router, Pinia, una API JSON
  y tiempo real con WebSockets (Laravel Reverb + Echo).

## Requisitos (en WSL2 con Ubuntu)

- PHP 8.3 o superior con las extensiones: `sqlite3`, `mbstring`, `xml`, `curl`, `zip`, `gd`
- Composer 2
- **Node.js 20.19 o superior** (incluye npm)
- Git
- VS Code con la extensión **WSL**

Para revisar: `php -v`, `php -m`, `composer -V`, `node -v` y `npm -v`.

## Instalación

Ejecuta los comandos **uno por uno** dentro de la terminal de Ubuntu (WSL):

1. Clonar el proyecto (en tu carpeta de Linux, no en `/mnt/c`, porque es mucho más rápido):
   ```
   cd ~
   git clone https://github.com/LuisDMN/miniRed.git miniRed
   cd miniRed
   ```
2. Instalar las dependencias de PHP (crea la carpeta `vendor/`):
   ```
   composer install
   ```
3. Crear tu archivo de configuración:
   ```
   cp .env.example .env
   ```
4. Generar la clave de la aplicación:
   ```
   php artisan key:generate
   ```
5. Crear el archivo de la base de datos SQLite:
   ```
   touch database/database.sqlite
   ```
6. Crear las tablas y cargar datos de prueba (11 usuarios y 30 posts):
   ```
   php artisan migrate --seed
   ```
7. Hacer visibles las imágenes subidas:
   ```
   php artisan storage:link
   ```
8. Instalar las dependencias del frontend (Vue, Vite, Echo...):
   ```
   npm install
   ```
9. Configurar Reverb (WebSockets). Esto agrega las variables `REVERB_*` a tu `.env`:
   ```
   php artisan reverb:install
   ```
   Para comprobarlo: `grep -E "BROADCAST_CONNECTION|REVERB" .env`. Debe decir
   `BROADCAST_CONNECTION=reverb` y tener valores en `REVERB_APP_KEY`, `REVERB_HOST` y `REVERB_PORT`.

10. Levantar MiniRed: se necesitan **3 terminales**, cada una con un comando:
    ```
    php artisan serve
    ```
    ```
    php artisan reverb:start
    ```
    ```
    npm run dev
    ```
11. Iniciar sesión en http://127.0.0.1:8000/login y abrir la SPA en **http://127.0.0.1:8000/app**

## Usuario de prueba

- Correo: `demo@minired.test`
- Contraseña: `password`

También puedes registrar tu propia cuenta en **Registrarse**.

## Qué se puede probar

### Unidad III (Blade)

| Función | Dónde |
|---|---|
| Feed con paginación | `/` |
| Registro / login / logout | `/register`, `/login` |
| Publicar con imagen (máx. 2 MB, JPG o PNG) | `/posts/create` |
| Comentar | Formulario debajo de cada post |
| Cambiar foto de perfil | `/profile/edit` |
| Descargar la imagen de un post | Enlace "Descargar imagen" |
| Solo el autor puede editar o borrar (middleware `owner`) | `/posts/{id}/edit` → 403 si no es tuyo |

### Unidad IV (SPA con Vue)

| Función | Dónde |
|---|---|
| Feed, publicar y dar like sin recargar | `/app` |
| Detalle de un post y comentar | `/app/posts/{id}` |
| Perfil de un usuario | `/app/users/{id}` |
| Página 404 | `/app/cualquier-cosa` |
| **Tiempo real:** abre otra ventana en **incógnito** con otro usuario; los posts y comentarios aparecen solos | Indicador **● En vivo** en la barra |

## Pendientes (no vienen en las guías)

- Vistas `posts.show` y `posts.edit` de Blade, y el uso de `authorize()` (Policies) en `PostController`
- `ProfileController@show` de Blade (perfil público `/users/{nombre}`)
- `LikeController` y `CommentController@destroy` de Blade (en la SPA, likes y comentarios sí funcionan vía la API)
- Guardar el avatar del formulario de registro