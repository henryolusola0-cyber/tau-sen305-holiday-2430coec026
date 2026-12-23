<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = Post::query()
            ->with(['user', 'category'])
            ->where('status', 'published')
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery
                    ->where('slug', $request->string('category')->toString()));
            })
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($searchQuery) use ($search): void {
                    $searchQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post): PostResource
    {
        abort_if($post->status !== 'published', 404);

        return new PostResource($post->load(['user', 'category', 'comments.user']));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['sometimes', 'in:draft,published'],
        ]);

        $status = $validated['status'] ?? 'draft';
        $post = $request->user()->posts()->create([
            ...$validated,
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(8)),
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
        ]);

        return (new PostResource($post->load(['user', 'category'])))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Post $post): PostResource
    {
        Gate::authorize('update', $post);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'body' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'required', 'in:draft,published'],
        ]);

        if (array_key_exists('title', $validated)) {
            $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(8));
        }

        if (array_key_exists('status', $validated)) {
            $validated['published_at'] = $validated['status'] === 'published'
                ? ($post->published_at ?? now())
                : null;
        }

        $post->update($validated);

        return new PostResource($post->load(['user', 'category']));
    }

    public function destroy(Post $post): Response
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return response()->noContent();
    }
}
