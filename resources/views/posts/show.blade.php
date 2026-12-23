<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — TAU-SEN 305 Blog</title>
    <script>
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/90">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-indigo-600 dark:text-slate-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 12H5m6 6l-6-6 6-6"/></svg>
                Back to articles
            </a>
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                    <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                    <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
                @auth
                    <a href="{{ route('dashboard') }}" class="secondary-button hidden sm:inline-flex">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="primary-button">Sign in</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        <x-flash-message :message="session('success')" />

        <article class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">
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

            <h1 class="max-w-4xl text-3xl font-bold leading-tight tracking-tight text-slate-950 sm:text-5xl dark:text-white">{{ $post->title }}</h1>
            <div class="mt-6 flex items-center gap-3 border-b border-slate-100 pb-6 dark:border-slate-800">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-slate-900 text-sm font-bold text-white dark:bg-indigo-600">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                <div>
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $post->user->name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $post->published_at?->format('F d, Y') ?? 'Draft' }} • {{ max(1, ceil(str_word_count($post->body) / 200)) }} min read</p>
                </div>
            </div>

            <div class="prose prose-slate mt-8 max-w-none text-lg leading-8 dark:prose-invert">
                {{ $post->body }}
            </div>
        </article>

        <!-- Comments Section -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-6 text-xl font-bold text-slate-950 dark:text-white">Comments <span class="text-slate-400">({{ $post->comments->count() }})</span></h2>

            @auth
                <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-8">
                    @csrf
                    <textarea name="body" rows="4" placeholder="Share your thoughts..." class="form-control mb-3" required>{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-600 text-xs mb-2">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="primary-button">Post comment</button>
                </form>
            @else
                <p class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-400">
                    Please <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">log in</a> to leave a comment.
                </p>
            @endauth

            <div class="space-y-4">
                @forelse($post->comments as $comment)
                    <div class="flex items-start justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                        <div>
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">
                                {{ $comment->user->name }}
                                <span class="ml-2 text-xs font-normal text-slate-500 dark:text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </p>
                            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">{{ $comment->body }}</p>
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
                    <p class="text-sm text-slate-500 dark:text-slate-400">No comments yet. Be the first to comment!</p>
                @endforelse
            </div>
        </section>
    </main>
    <footer class="mx-auto max-w-5xl px-4 pb-8 text-center text-xs text-slate-400 sm:px-6 dark:text-slate-500">
        TAU-SEN 305 Blog · Share what you learn.
    </footer>
</body>
</html>
