<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Content editor</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">Create a new post</h1>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                <form method="POST" action="{{ route('posts.store') }}" class="grid gap-6">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Post title</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Enter a clear and descriptive title" required>
                        @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Category</label>
                        <select name="category_id" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Article content</label>
                        <textarea name="body" rows="12" class="form-control leading-7" placeholder="Write your article..." required>{{ old('body') }}</textarea>
                        @error('body') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Publication status</label>
                        <select name="status" class="form-control">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('dashboard') }}" class="secondary-button">Cancel</a>
                        <button type="submit" class="primary-button">Publish post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
