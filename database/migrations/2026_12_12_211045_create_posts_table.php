<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            // Autor del post. Si se borra el usuario, se borran sus posts.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');                 // contenido del post
            $table->string('image')->nullable(); // imagen opcional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
