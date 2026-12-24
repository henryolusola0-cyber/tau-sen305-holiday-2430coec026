<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — TAU-SEN 305 Blog Platform</title>
    <script>
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-site-header />

    <main class="page-container max-w-5xl py-8 sm:py-12">
        <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-white hover:text-emerald-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 12H5m6 6-6-6 6-6"/></svg>
            All posts
        </a>

        <x-flash-message :message="session('success')" />

        <article class="surface-card overflow-hidden">
            <header class="border-b border-stone-200 bg-white px-6 py-8 sm:px-12 sm:py-12 dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                    <span class="category-pill">{{ $post->category->name }}</span>
                    @can('update', $post)
                        <div class="flex items-center gap-2">
                            <a href="{{ route('posts.edit', $post) }}" class="secondary-button px-4 py-2">Edit post</a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="danger-button px-4 py-2">Delete</button>
                            </form>
                        </div>
                    @endcan
                </div>

                <p class="eyebrow">From the TAU-SEN 305 blog</p>
                <h1 class="editorial-title mt-4 max-w-4xl text-4xl leading-[1.08] sm:text-5xl lg:text-6xl">{{ $post->title }}</h1>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-5 border-t border-stone-200 pt-6 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-lime-200 text-sm font-bold text-emerald-950 dark:bg-emerald-800 dark:text-emerald-100">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $post->user->name }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $post->published_at?->format('F d, Y') ?? 'Draft' }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ max(1, ceil(str_word_count($post->body) / 200)) }} min read</p>
                </div>
            </header>

            <div class="px-6 py-8 sm:px-12 sm:py-12">
                <div class="article-copy max-w-3xl">{{ $post->body }}</div>
            </div>
        </article>

        <section class="mt-8" aria-labelledby="comments-heading">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Continue the conversation</p>
                    <h2 id="comments-heading" class="editorial-title mt-2 text-3xl">Responses <span class="font-sans text-base font-semibold text-slate-400">({{ $post->comments->count() }})</span></h2>
                </div>
            </div>

            <div class="surface-card p-6 sm:p-8">
                @auth
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-8">
                        @csrf
                        <label for="comment-body" class="field-label">Add to the conversation</label>
                        <textarea id="comment-body" name="body" rows="4" placeholder="Share a thoughtful response…" class="form-control resize-y" required>{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-2 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>
                        @enderror
                        <div class="mt-3 flex justify-end">
                            <button type="submit" class="primary-button">Post response</button>
                        </div>
                    </form>
                @else
                    <div class="mb-8 rounded-2xl border border-stone-200 bg-stone-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                        <p class="text-sm leading-6 text-slate-600 dark:text-slate-300">Have something to add? Sign in to join the conversation.</p>
                        <a href="{{ route('login') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-emerald-800 hover:underline dark:text-emerald-300">Sign in to respond <span aria-hidden="true">↗</span></a>
                    </div>
                @endauth

                <div class="grid gap-4">
                    @forelse($post->comments as $comment)
                        <article class="rounded-2xl border border-stone-200 bg-stone-50/80 p-5 dark:border-slate-800 dark:bg-slate-950/70">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-xs font-bold text-emerald-900 ring-1 ring-stone-200 dark:bg-slate-900 dark:text-emerald-300 dark:ring-slate-700">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $comment->user->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                @can('delete', $comment)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete comment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 dark:text-rose-300 dark:hover:bg-rose-950/50">Delete</button>
                                    </form>
                                @endcan
                            </div>
                            <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-stone-300 px-5 py-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">No responses yet. Start the conversation.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    <x-site-footer />
</body>
</html>
