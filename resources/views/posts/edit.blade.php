<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Content editor</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-950 dark:text-white">Edit post</h1>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                <form method="POST" action="{{ route('posts.update', $post) }}" class="grid gap-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Post title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" class="form-control" required>
                        @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category_id" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Category</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="body" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Article content</label>
                        <textarea id="body" name="body" rows="12" class="form-control leading-7" required>{{ old('body', $post->body) }}</textarea>
                        @error('body') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-sm font-bold text-slate-700 dark:text-slate-300">Publication status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end dark:border-slate-800">
                        <a href="{{ route('dashboard') }}" class="secondary-button">Cancel</a>
                        <button type="submit" class="primary-button">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
