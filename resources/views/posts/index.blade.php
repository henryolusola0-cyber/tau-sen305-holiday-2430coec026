<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAU-SEN 305 Blog</title>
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
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                    <x-brand-mark class="h-5 w-5" />
                </span>
                <span class="font-bold tracking-tight text-slate-950 dark:text-white">TAU-SEN 305 <span class="text-indigo-600">Blog</span></span>
            </a>
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleTheme()" aria-label="Toggle color theme" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z"/></svg>
                    <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
                @auth
                    <a href="{{ route('dashboard') }}" class="secondary-button hidden sm:inline-flex">Dashboard</a>
                    <a href="{{ route('posts.create') }}" class="primary-button">New post</a>
                @else
                    <a href="{{ route('login') }}" class="secondary-button hidden sm:inline-flex">Sign in</a>
                    <a href="{{ route('register') }}" class="primary-button">Create account</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <section class="border-b border-slate-200/70 bg-white dark:border-slate-800 dark:bg-slate-950">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
                <div class="max-w-3xl">
                    <p class="mb-4 text-sm font-bold uppercase tracking-[0.18em] text-indigo-600 dark:text-indigo-400">Community journal</p>
                    <h1 class="text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl dark:text-white">Ideas, stories, and practical guides for technology students.</h1>
                    <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-400">Explore thoughtful articles from the TAU-SEN 305 community and share knowledge with fellow students.</p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <x-flash-message :message="session('success')" />

            <form method="GET" action="{{ route('posts.index') }}" class="mb-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px_auto] dark:border-slate-800 dark:bg-slate-900">
                <label class="relative">
                    <span class="sr-only">Search articles</span>
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35m1.35-5.15a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="form-control h-12 pl-12">
                </label>
                <select name="category" class="form-control h-12">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="primary-button h-12 px-6">Search</button>
            </form>

            @if($posts->count())
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Latest articles</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">{{ $posts->total() }} published posts</h2>
                    </div>
                    @if(request('search') || request('category'))
                        <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Clear filters</a>
                    @endif
                </div>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $post)
                        <article class="blog-card">
                            <a href="{{ route('posts.show', $post) }}" class="flex flex-1 flex-col p-6">
                                <div class="mb-5 flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">{{ $post->category->name }}</span>
                                    <span class="text-xs text-slate-400">{{ $post->published_at?->diffForHumans() }}</span>
                                </div>
                                <h2 class="text-xl font-bold leading-snug text-slate-950 transition group-hover:text-indigo-600 dark:text-white">{{ $post->title }}</h2>
                                <p class="mt-3 flex-1 text-sm leading-6 text-slate-600 dark:text-slate-400">{{ Str::limit($post->body, 145) }}</p>
                                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5 text-sm dark:border-slate-800">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-full bg-slate-900 text-xs font-bold text-white dark:bg-indigo-600">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                                        <span class="font-medium text-slate-700 dark:text-slate-300">{{ $post->user->name }}</span>
                                    </div>
                                    <span class="inline-flex items-center gap-1 font-semibold text-indigo-600 dark:text-indigo-400">
                                        Read
                                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                                    </span>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
                <div class="mt-10">{{ $posts->links() }}</div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-900">
                    <p class="text-lg font-bold text-slate-900 dark:text-white">No articles found</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Try another search term or category.</p>
                    <a href="{{ route('posts.index') }}" class="primary-button mt-6">View all articles</a>
                </div>
            @endif
        </section>
    </main>
    <footer class="border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8 dark:text-slate-400">
            <span>© {{ now()->year }} TAU-SEN 305 Blog</span>
            <span>Ideas shared by students, for students.</span>
        </div>
    </footer>
</body>
</html>
