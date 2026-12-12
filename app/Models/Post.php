<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory; // necesario para usar PostFactory en el seeder

    // Solo estas columnas se pueden asignar en masa.
    protected $fillable = ['user_id', 'body', 'image'];

    public function user()
    {
        // Un Post PERTENECE A un user.
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        // Usuarios que dieron "me gusta" a este post, vía la tabla "likes".
        return $this->belongsToMany(User::class, 'likes')
                    ->withTimestamps(); // mantiene created_at/updated_at en la pivote
    }
}
