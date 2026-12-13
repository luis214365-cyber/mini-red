<?php

namespace App\Http\Controllers\Api;

use App\Events\CommentCreated;
use App\Events\PostCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class SpaController extends Controller
{
    // Consulta base: autor, contadores y si YO ya di "me gusta".
    private function posts(Request $request)
    {
        return Post::with('user')
            ->withCount(['likes', 'comments'])
            ->withExists(['likes as liked_by_me' => fn ($q) => $q->where('users.id', $request->user()->id)]);
    }

    private function onePost(Request $request, int $id): PostResource
    {
        return new PostResource($this->posts($request)->findOrFail($id));
    }

    // GET /api/feed
    public function feed(Request $request)
    {
        return PostResource::collection(
            $this->posts($request)->latest()->latest('id')->take(20)->get()
        );
    }

    // GET /api/posts/{post}
    public function show(Request $request, Post $post)
    {
        return $this->onePost($request, $post->id)->additional([
            'comments' => CommentResource::collection($post->comments()->with('user')->oldest()->get()),
        ]);
    }

    // POST /api/posts
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post = $request->user()->posts()->create($data);

        // Avisa a todos. Si Reverb está apagado, el post se guarda igual.
        rescue(fn () => PostCreated::dispatch($post));

        return $this->onePost($request, $post->id)->response()->setStatusCode(201);
    }

    // POST /api/posts/{post}/like  (da o quita)
    public function like(Request $request, Post $post)
    {
        $post->likes()->toggle($request->user()->id);

        return $this->onePost($request, $post->id);
    }

    // POST /api/posts/{post}/comments
    public function comment(Request $request, Post $post)
    {
        $data = $request->validate(['body' => 'required|string|max:300']);

        $comment = $post->comments()->create($data + ['user_id' => $request->user()->id]);

        rescue(fn () => CommentCreated::dispatch($comment));

        return new CommentResource($comment->load('user'));
    }

    // GET /api/users/{user}
    public function profile(Request $request, User $user)
    {
        return (new UserResource($user))->additional([
            'stats' => [
                'posts'     => $user->posts()->count(),
                'followers' => $user->followers()->count(),
                'following' => $user->following()->count(),
            ],
            'posts' => PostResource::collection(
                $this->posts($request)->where('user_id', $user->id)->latest()->get()
            ),
        ]);
    }
}
