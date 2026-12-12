<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Crea un usuario asociado (o puedes sobreescribirlo al llamar)
            'user_id' => User::factory(),
            'body'    => fake()->sentence(12), // una frase de ~12 palabras
            'image'   => null,
        ];
    }
}
