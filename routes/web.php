<?php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;

Route::get('/Saludo', function () {
    return '¡Hola, MiniRed!';
});

// 1. Portada: el muro de posts
Route::get('/', [PostController::class, 'index'])->name('home');

// ---------------- Autenticación (solo invitados) : rutas 2-5 ----------------
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1') // anti fuerza bruta: 5 intentos por minuto
        ->name('login.store');
});

// ---------------- Todo lo que exige sesión iniciada ----------------
Route::middleware('auth')->group(function () {
    // 6. Logout
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // 8, 9. Crear post (se definen ANTES que /posts/{post} para que "create" no se tome como un id)
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('posts.store');

    // 11, 12, 13. Editar / actualizar / borrar: además de auth, hay que ser el DUEÑO (middleware "owner")
    Route::middleware('owner')->group(function () {
        Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::match(['put', 'patch'], '/posts/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    });

    // 14, 15. Comentarios
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // 16, 17. Likes
    Route::post('/posts/{post}/like', [LikeController::class, 'store'])->name('likes.store');
    Route::delete('/posts/{post}/like', [LikeController::class, 'destroy'])->name('likes.destroy');

    // 19, 20. Editar mi perfil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // 21, 22. Seguir / dejar de seguir (FollowController es invocable + destroy)
    Route::post('/users/{user}/follow', FollowController::class)->name('follow.store');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('follow.destroy');
});

// ---------------- Públicas : rutas 7, 10, 18, 23 ----------------
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show')->whereNumber('post');
Route::get('/posts/{post}/image/download', [PostController::class, 'downloadImage'])
    ->name('posts.image.download')->whereNumber('post');
Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profiles.show')->whereNumber('user');

// ---------------- SPA de Vue (Unidad IV) ----------------
Route::get('/app/{any?}', function (\Illuminate\Http\Request $request) {
    return view('spa', [
        'user' => ['data' => (new \App\Http\Resources\UserResource($request->user()))->resolve()],
    ]);
})->where('any', '.*')->middleware('auth')->name('spa');

// ---------------- API JSON para la SPA (misma sesión del login) ----------------
Route::prefix('api')->middleware('auth')->controller(\App\Http\Controllers\Api\SpaController::class)->group(function () {
    Route::get('/feed', 'feed');
    Route::get('/posts/{post}', 'show');
    Route::post('/posts', 'store')->middleware('throttle:30,1');
    Route::post('/posts/{post}/like', 'like');
    Route::post('/posts/{post}/comments', 'comment');
    Route::get('/users/{user}', 'profile');
});
