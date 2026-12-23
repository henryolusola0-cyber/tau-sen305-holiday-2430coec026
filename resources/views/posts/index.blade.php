<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAU-SEN 305 Blog Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">TAU-SEN 305 Blog</a>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600 font-medium">My Dashboard</a>
                    <a href="{{ route('posts.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">+ New Post</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('posts.index') }}" class="bg-white p-4 rounded-xl shadow-sm mb-8 flex flex-col md:flex-row gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles by title or content..." class="flex-1 rounded-lg border-gray-300">
            <select name="category" class="rounded-lg border-gray-300">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Filter</button>
            @if(request('search') || request('category'))
                <a href="{{ route('posts.index') }}" class="px-4 py-2 text-gray-600 hover:underline text-center">Reset</a>
            @endif
        </form>

        @if($posts->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($posts as $post)
                    <article class="bg-white rounded-xl shadow-sm p-6 flex flex-col justify-between border hover:shadow-md transition">
                        <div>
                            <span class="inline-block text-xs font-semibold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full mb-3">
                                {{ $post->category->name }}
                            </span>
                            <h2 class="text-lg font-bold mb-2">
                                <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-600">{{ $post->title }}</a>
                            </h2>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($post->body, 130) }}</p>
                        </div>
                        <div class="pt-4 border-t text-xs text-gray-500 flex justify-between items-center">
                            <span>By {{ $post->user->name }}</span>
                            <span>{{ $post->published_at?->format('M d, Y') }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @else
            <div class="bg-white p-8 rounded-xl text-center text-gray-500">
                No published posts found matching your criteria.
            </div>
        @endif
    </main>
</body>
</html>
