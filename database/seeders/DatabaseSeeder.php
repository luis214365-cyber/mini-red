<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos 10 usuarios, y para cada uno, 3 posts.
        User::factory()
            ->count(10)
            ->has(Post::factory()->count(3)) // relación: cada user tiene 3 posts
            ->create();

        // Un usuario de prueba fijo para poder iniciar sesión
        User::factory()->create([
            'name' => 'Alumno Demo',
            'email' => 'demo@minired.test',
        ]);
    }
}
