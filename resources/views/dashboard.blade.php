<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Blog Posts</h2>
            <div class="flex gap-3">
                <a href="{{ route('home') }}" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50">View Public Blog</a>
                <a href="{{ route('posts.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">+ New Post</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($posts->count())
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b text-sm text-gray-500">
                                <th class="py-3">Title</th>
                                <th class="py-3">Category</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-sm">
                            @foreach($posts as $post)
                                <tr>
                                    <td class="py-3 font-medium">
                                        <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 hover:underline">{{ $post->title }}</a>
                                    </td>
                                    <td class="py-3">{{ $post->category->name }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($post->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right space-x-3">
                                        <a href="{{ route('posts.edit', $post) }}" class="text-amber-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-6">You haven't written any posts yet. Click "+ New Post" to create one!</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
