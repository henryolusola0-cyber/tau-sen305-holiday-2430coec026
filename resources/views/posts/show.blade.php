<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — TAU-SEN 305 Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-indigo-600 font-semibold hover:underline">&larr; Back to All Posts</a>
            @auth
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:text-indigo-600">Dashboard</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <article class="bg-white rounded-xl shadow-sm p-8 mb-8 border">
            <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                <span class="text-xs font-semibold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full">
                    {{ $post->category->name }}
                </span>
                @can('update', $post)
                    <div class="flex gap-3 text-sm">
                        <a href="{{ route('posts.edit', $post) }}" class="text-amber-600 hover:underline font-medium">Edit Post</a>
                        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-medium">Delete Post</button>
                        </form>
                    </div>
                @endcan
            </div>

            <h1 class="text-3xl font-bold mb-2">{{ $post->title }}</h1>
            <p class="text-sm text-gray-500 mb-6">
                By <span class="font-medium text-gray-700">{{ $post->user->name }}</span> • {{ $post->published_at?->format('M d, Y') ?? 'Draft' }}
            </p>

            <div class="prose max-w-none text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $post->body }}
            </div>
        </article>

        <!-- Comments Section -->
        <section class="bg-white rounded-xl shadow-sm p-8 border">
            <h2 class="text-xl font-bold mb-6">Comments ({{ $post->comments->count() }})</h2>

            @auth
                <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-8">
                    @csrf
                    <textarea name="body" rows="3" placeholder="Write a comment..." class="w-full rounded-lg border-gray-300 mb-2" required>{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-600 text-xs mb-2">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-indigo-700">Post Comment</button>
                </form>
            @else
                <p class="text-sm text-gray-600 mb-6 bg-gray-50 p-4 rounded-lg">
                    Please <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">log in</a> to leave a comment.
                </p>
            @endauth

            <div class="space-y-4">
                @forelse($post->comments as $comment)
                    <div class="p-4 bg-gray-50 rounded-lg border flex justify-between items-start gap-4">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $comment->user->name }}
                                <span class="text-xs font-normal text-gray-500 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </p>
                            <p class="text-gray-700 text-sm mt-1">{{ $comment->body }}</p>
                        </div>
                        @can('delete', $comment)
                            <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete comment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        @endcan
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No comments yet. Be the first to comment!</p>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
