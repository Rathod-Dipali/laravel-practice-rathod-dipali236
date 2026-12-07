@extends('layout.app')

@section('title', 'All Posts')

@section('content')

    <div class="flex justify-between items-center mb-8">

        <h1 class="text-3xl font-bold text-gray-800">
            All Blog Posts
        </h1>

        <a href="{{ route('posts.create') }}" class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">
            + Create Post
        </a>

    </div>

    <form action="{{ route('posts.index') }}" method="GET" class="mb-8">

        <div class="flex gap-3">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts by title..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">

            <button class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900">
                Search
            </button>

            @if (request('search'))
                <a href="{{ route('posts.index') }}" class="bg-gray-300 px-5 py-3 rounded-lg">
                    Clear
                </a>
            @endif

        </div>

    </form>

    @if ($posts->count())

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach ($posts as $post)
                <div class="bg-white rounded-xl shadow-md overflow-hidden">

                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                            class="w-full h-52 object-cover">
                    @else
                        <div class="w-full h-52 bg-gray-200 flex items-center justify-center text-gray-500">
                            No Image
                        </div>
                    @endif

                    <div class="p-5">

                        <h2 class="text-xl font-bold text-gray-800 mb-2">
                            {{ $post->title }}
                        </h2>

                        <p class="text-gray-600 mb-3">
                            {{ Str::limit($post->description, 120) }}
                        </p>

                        <p class="text-sm text-gray-500 mb-4">
                            By {{ $post->user->name }}
                        </p>

                        <div class="flex justify-between items-center">

                            <a href="{{ route('posts.show', $post) }}"
                                class="text-indigo-600 font-semibold hover:underline">
                                Read More
                            </a>

                            @if ($post->user_id === auth()->id())
                                <div class="flex gap-3">

                                    <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this post?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 hover:underline">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            @endif

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl p-10 text-center shadow">

            <h2 class="text-xl font-semibold text-gray-700">
                No posts found.
            </h2>

            <p class="text-gray-500 mt-2">
                Create your first blog post!
            </p>

        </div>

    @endif

@endsection
