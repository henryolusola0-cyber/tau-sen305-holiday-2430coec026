<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Writer workspace / New post</p>
                <h1 class="editorial-title mt-2 text-4xl sm:text-5xl">Start with an idea.</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">Write something useful, personal, or curious. Your post will be part of the TAU-SEN 305 blog.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="secondary-button">Back to workspace</a>
        </div>
    </x-slot>

    <div class="page-container py-8 sm:py-12">
        <div class="mx-auto max-w-5xl">
            <x-flash-message :message="session('success')" />

            <form method="POST" action="{{ route('posts.store') }}" class="surface-card overflow-hidden">
                @csrf
                <div class="grid gap-7 p-6 sm:p-9">
                    <div>
                        <label for="title" class="field-label">Post title</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" class="form-control text-lg" placeholder="Give your post a clear, memorable title" required>
                        @error('title') <p class="mt-2 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="category_id" class="field-label">Topic</label>
                            <select id="category_id" name="category_id" class="form-control" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-2 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="status" class="field-label">Visibility</label>
                            <select id="status" name="status" class="form-control">
                                <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Publish now</option>
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Keep as draft</option>
                            </select>
                            <p class="mt-2 text-xs leading-5 text-slate-500 dark:text-slate-400">Drafts stay private until you publish them.</p>
                        </div>
                    </div>

                    <div>
                        <label for="body" class="field-label">Your post</label>
                        <textarea id="body" name="body" rows="16" class="form-control resize-y leading-7" placeholder="Start writing here…" required>{{ old('body') }}</textarea>
                        @error('body') <p class="mt-2 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-stone-200 bg-stone-50/80 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-9 dark:border-slate-800 dark:bg-slate-950/60">
                    <p class="text-xs text-slate-500 dark:text-slate-400">You can edit your post after publishing.</p>
                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <a href="{{ route('dashboard') }}" class="secondary-button">Cancel</a>
                        <button type="submit" class="primary-button">Publish post</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
