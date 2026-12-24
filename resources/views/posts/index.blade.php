<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Stories, practical guides, and ideas from the TAU-SEN 305 technology student community.">
    <title>TAU-SEN 305 Journal — Stories for curious minds</title>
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

    <main>
        <section class="overflow-hidden border-b border-stone-200 bg-[#f7f6f1] dark:border-slate-800 dark:bg-slate-950">
            <div class="page-container grid gap-12 py-14 sm:py-18 lg:grid-cols-[1.12fr_.88fr] lg:items-center lg:gap-16 lg:py-24">
                <div class="max-w-3xl">
                    <p class="eyebrow flex items-center gap-3">
                        <span class="h-px w-8 bg-emerald-700 dark:bg-emerald-400"></span>
                        The TAU-SEN 305 community journal
                    </p>
                    <h1 class="editorial-title mt-6 text-5xl leading-[1.03] sm:text-6xl lg:text-7xl">
                        Ideas travel<br>
                        further when<br>
                        <span class="text-emerald-800 dark:text-emerald-300">we share them.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600 dark:text-slate-400">
                        Notes from the people building, learning, and experimenting with technology. Find a new perspective—or add your own.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route('posts.create') }}" class="primary-button">Write a story <span aria-hidden="true">↗</span></a>
                        @else
                            <a href="{{ route('register') }}" class="primary-button">Share your first story <span aria-hidden="true">↗</span></a>
                        @endauth
                        <a href="#latest-stories" class="secondary-button">Explore the journal</a>
                    </div>
                </div>

                <aside class="relative isolate flex min-h-[310px] flex-col justify-between overflow-hidden rounded-[2rem] bg-emerald-950 p-7 text-white sm:min-h-[370px] sm:p-10">
                    <div class="pointer-events-none absolute -right-20 -top-24 -z-10 h-72 w-72 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -right-4 -top-8 -z-10 h-48 w-48 rounded-full border border-white/10"></div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-lime-300">A living notebook</span>
                        <span class="grid h-11 w-11 place-items-center rounded-full border border-white/20 text-lime-200">
                            <x-brand-mark class="h-6 w-6" />
                        </span>
                    </div>
                    <div>
                        <p class="max-w-md font-serif text-4xl leading-tight sm:text-5xl">Curiosity is better when it’s shared.</p>
                        <p class="mt-4 max-w-sm text-sm leading-6 text-emerald-100/75">A home for practical lessons, thoughtful opinions, and works in progress.</p>
                    </div>
                    <div class="flex items-end justify-between border-t border-white/15 pt-5">
                        <div>
                            <p class="font-serif text-3xl">{{ $posts->total() }}</p>
                            <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-emerald-100/65">Stories found</p>
                        </div>
                        <div class="text-right">
                            <p class="font-serif text-3xl">{{ $categories->count() }}</p>
                            <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-emerald-100/65">Topics to explore</p>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section id="latest-stories" class="page-container py-12 sm:py-16">
            <x-flash-message :message="session('success')" />

            <div class="mb-5 flex flex-col gap-2 sm:mb-7 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="eyebrow">The archive</p>
                    <h2 class="editorial-title mt-2 text-3xl sm:text-4xl">Find your next read.</h2>
                </div>
                <p class="max-w-md text-sm leading-6 text-slate-500 dark:text-slate-400">Search by topic or keyword and discover something useful from the community.</p>
            </div>

            <form method="GET" action="{{ route('posts.index') }}" class="surface-card mb-10 grid gap-3 p-3 sm:grid-cols-[minmax(0,1fr)_230px_auto]">
                <label class="relative">
                    <span class="sr-only">Search articles</span>
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m20 20-4.2-4.2m1.7-5.3a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search stories, ideas, topics…" class="form-control h-12 rounded-full border-transparent bg-stone-50 pl-12 focus:border-emerald-700 dark:border-transparent dark:bg-slate-950">
                </label>
                <label>
                    <span class="sr-only">Filter by category</span>
                    <select name="category" class="form-control h-12 rounded-full border-stone-200 bg-white dark:border-slate-700 dark:bg-slate-950">
                        <option value="">All topics</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="primary-button h-12 px-7">Search stories</button>
            </form>

            @if($posts->count())
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ request('search') || request('category') ? 'Your results' : 'Fresh from the journal' }}</p>
                        <h3 class="mt-1 text-xl font-bold text-slate-950 dark:text-white">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('story', $posts->total()) }}</h3>
                    </div>
                    @if(request('search') || request('category'))
                        <a href="{{ route('posts.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 dark:text-emerald-300 dark:hover:bg-emerald-950/50">Clear filters</a>
                    @endif
                </div>

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($posts as $post)
                        <article class="article-card group">
                            <a href="{{ route('posts.show', $post) }}" class="flex h-full flex-col p-6 sm:p-7">
                                <div class="mb-7 flex items-center justify-between gap-3">
                                    <span class="category-pill">{{ $post->category->name }}</span>
                                    <span class="text-xs text-slate-400">{{ $post->published_at?->diffForHumans() }}</span>
                                </div>
                                <h4 class="editorial-title text-2xl leading-tight transition group-hover:text-emerald-800 dark:group-hover:text-emerald-300">{{ $post->title }}</h4>
                                <p class="mt-4 flex-1 text-sm leading-6 text-slate-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($post->body, 150) }}</p>
                                <div class="mt-7 flex items-center justify-between gap-3 border-t border-stone-100 pt-5 dark:border-slate-800">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-lime-200 text-xs font-bold text-emerald-950 dark:bg-emerald-800 dark:text-emerald-100">{{ strtoupper(substr($post->user->name, 0, 1)) }}</span>
                                        <span class="truncate text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $post->user->name }}</span>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-emerald-800 dark:text-emerald-300">
                                        Read story
                                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                    </span>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
                <div class="mt-10">{{ $posts->links() }}</div>
            @else
                <div class="surface-card px-6 py-16 text-center">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                        <x-brand-mark class="h-7 w-7" />
                    </span>
                    <h3 class="editorial-title mt-5 text-2xl">No stories found.</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Try a different search or open the full journal.</p>
                    <a href="{{ route('posts.index') }}" class="primary-button mt-6">Browse all stories</a>
                </div>
            @endif
        </section>
    </main>

    <x-site-footer />
</body>
</html>
