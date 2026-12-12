<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            // Quien SIGUE
            $table->foreignId('follower_id')
                  ->constrained('users')     // ambas apuntan a la tabla users
                  ->cascadeOnDelete();
            // A quién SE SIGUE
            $table->foreignId('following_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->timestamps();

            // No se puede seguir dos veces a la misma persona.
            $table->unique(['follower_id', 'following_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
