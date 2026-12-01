<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'avatar', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ---------------------------------------------------------------
    // Relaciones (Guía 04, sección 8)
    // ---------------------------------------------------------------

    public function posts()
    {
        // Un User TIENE MUCHOS posts.
        return $this->hasMany(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likedPosts()
    {
        // Posts a los que ESTE usuario dio "me gusta".
        return $this->belongsToMany(Post::class, 'likes')
                    ->withTimestamps();
    }

    /**
     * Usuarios a los que ESTE usuario sigue (sus "seguidos").
     * En la tabla follows, este usuario es el follower_id,
     * y los seguidos son los following_id.
     */
    public function following()
    {
        return $this->belongsToMany(
            User::class,   // se relaciona con otros User
            'follows',     // tabla pivote
            'follower_id', // columna que representa a ESTE usuario
            'following_id' // columna que representa al OTRO usuario (el seguido)
        )->withTimestamps();
    }

    /**
     * Usuarios que siguen a ESTE usuario (sus "seguidores").
     * Es la dirección inversa: aquí este usuario es el following_id,
     * y los seguidores son los follower_id.
     */
    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'following_id', // columna que representa a ESTE usuario
            'follower_id'   // columna que representa al OTRO (el seguidor)
        )->withTimestamps();
    }

    /**
     * Comentarios recibidos en todos los posts de este usuario.
     * Ruta: User --(posts.user_id)--> Post --(comments.post_id)--> Comment
     */
    public function commentsOnMyPosts(): HasManyThrough
    {
        return $this->hasManyThrough(
            Comment::class, // modelo final que quiero obtener
            Post::class,    // modelo intermedio
            'user_id',      // FK en la tabla intermedia (posts.user_id) que apunta a users
            'post_id',      // FK en la tabla final (comments.post_id) que apunta a posts
            'id',           // clave local en users
            'id'            // clave local en posts
        );
    }

    // ---------------------------------------------------------------
    // Accessors y mutators (Guía 04, sección 10)
    // ---------------------------------------------------------------

    /**
     * ACCESSOR: avatar_url
     * No es una columna real; se calcula al vuelo a partir de "avatar".
     * Si el usuario no tiene avatar, devolvemos uno por defecto.
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->avatar
                ? asset('storage/' . $this->avatar)
                : 'https://via.placeholder.com/80?text=' . substr($this->name, 0, 1),
        );
    }

    /**
     * MUTATOR (ejemplo): guardar siempre el email en minúsculas.
     */
    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtolower($value),
        );
    }
}