<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <- clave para auth
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Campos que SÍ se pueden asignar masivamente (User::create([...])).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'bio',
    ];

    /**
     * Campos que NUNCA se muestran al serializar (ej. al convertir a JSON).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ---------------- Relaciones (Guía 04) ----------------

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
     * ACCESSOR: avatar_url (Guía 04, sección 10)
     * No es una columna real; se calcula al vuelo a partir de "avatar".
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->avatar
                ? asset('storage/' . $this->avatar)
                : 'https://via.placeholder.com/80?text=' . substr($this->name, 0, 1),
        );
    }
}
