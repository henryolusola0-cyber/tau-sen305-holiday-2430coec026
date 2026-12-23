<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Author workspace</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">My blog posts</h1>
            </div>
            <a href="{{ route('posts.create') }}" class="primary-button">+ New post</a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                @php
                    $publishedCount = $posts->where('status', 'published')->count();
                    $draftCount = $posts->where('status', 'draft')->count();
                @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total posts</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950 dark:text-white">{{ $posts->count() }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Published</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $publishedCount }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Drafts</p>
                    <p class="mt-2 text-3xl font-bold text-amber-600">{{ $draftCount }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                @if($posts->count())
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left">
                            <thead class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:text-slate-400">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Post</th>
                                    <th class="px-6 py-4 font-semibold">Category</th>
                                    <th class="px-6 py-4 font-semibold">Status</th>
                                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach($posts as $post)
                                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td class="max-w-md px-6 py-5">
                                            <a href="{{ route('posts.show', $post) }}" class="font-bold text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">{{ $post->title }}</a>
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Updated {{ $post->updated_at->diffForHumans() }}</p>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-slate-600 dark:text-slate-300">{{ $post->category->name }}</td>
                                        <td class="px-6 py-5">
                                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' }}">{{ ucfirst($post->status) }}</span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('posts.edit', $post) }}" class="secondary-button px-3">Edit</a>
                                                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-xl border border-red-200 px-3 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/40">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <p class="text-lg font-bold text-slate-950 dark:text-white">Your first article starts here</p>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Create a post and share it with the community.</p>
                        <a href="{{ route('posts.create') }}" class="primary-button mt-6">Create a post</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
