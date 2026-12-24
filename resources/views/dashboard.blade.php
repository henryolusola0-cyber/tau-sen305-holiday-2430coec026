<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Your corner of the journal</p>
                <h1 class="editorial-title mt-2 text-4xl sm:text-5xl">Good to see you, {{ Str::before(Auth::user()->name, ' ') }}.</h1>
                <p class="mt-3 text-sm leading-6 text-slate-500 dark:text-slate-400">Manage your writing and keep your ideas moving.</p>
            </div>
            <a href="{{ route('posts.create') }}" class="primary-button">Write a story <span aria-hidden="true">↗</span></a>
        </div>
    </x-slot>

    <div class="page-container py-8 sm:py-12">
        <x-flash-message :message="session('success')" />

        @php
            $publishedCount = $posts->where('status', 'published')->count();
            $draftCount = $posts->where('status', 'draft')->count();
        @endphp

        <section class="mb-10 grid gap-4 sm:grid-cols-3" aria-label="Your writing at a glance">
            <div class="surface-card p-6">
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">All stories</p>
                <p class="mt-3 font-serif text-4xl text-slate-950 dark:text-white">{{ $posts->count() }}</p>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Everything you’ve written</p>
            </div>
            <div class="surface-card p-6">
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Published</p>
                <p class="mt-3 font-serif text-4xl text-emerald-800 dark:text-emerald-300">{{ $publishedCount }}</p>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Stories visible to readers</p>
            </div>
            <div class="surface-card p-6">
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Drafts</p>
                <p class="mt-3 font-serif text-4xl text-amber-700 dark:text-amber-300">{{ $draftCount }}</p>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Ideas still in progress</p>
            </div>
        </section>

        <section aria-labelledby="your-stories-heading">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">The writing desk</p>
                    <h2 id="your-stories-heading" class="editorial-title mt-2 text-3xl">Your stories</h2>
                </div>
                <a href="{{ route('home') }}" class="hidden rounded-full px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 sm:inline-flex dark:text-emerald-300 dark:hover:bg-emerald-950/50">View public journal</a>
            </div>

            @if($posts->count())
                <div class="grid gap-3">
                    @foreach($posts as $post)
                        <article class="surface-card flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                            <div class="min-w-0">
                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <span class="category-pill">{{ $post->category->name }}</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-50 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300' }}">{{ ucfirst($post->status) }}</span>
                                </div>
                                <a href="{{ route('posts.show', $post) }}" class="editorial-title block truncate text-2xl transition hover:text-emerald-800 dark:hover:text-emerald-300">{{ $post->title }}</a>
                                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Updated {{ $post->updated_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <a href="{{ route('posts.edit', $post) }}" class="secondary-button px-4 py-2.5">Edit</a>
                                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-button px-4 py-2.5">Delete</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="surface-card px-6 py-16 text-center">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-lime-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">
                        <x-brand-mark class="h-7 w-7" />
                    </span>
                    <h3 class="editorial-title mt-5 text-2xl">Your first story starts here.</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500 dark:text-slate-400">Share a lesson, a project, or a question with the community. You can save it as a draft before publishing.</p>
                    <a href="{{ route('posts.create') }}" class="primary-button mt-6">Create your first story</a>
                </div>
            @endif
        </section>
    </div>

    <x-site-footer />
</x-app-layout>
