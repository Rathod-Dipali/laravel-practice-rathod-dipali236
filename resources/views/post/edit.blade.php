@extends('layout.app')

@section('title', 'Edit Post')

@section('content')

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Edit Post
        </h1>

        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-5">

            @csrf
            @method('PUT')

            <div>

                <label class="block font-medium text-gray-700 mb-2">
                    Post Title
                </label>

                <input type="text" name="title" value="{{ old('title', $post->title) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3">

                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="block font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea name="description" rows="7" class="w-full border border-gray-300 rounded-lg px-4 py-3">{{ old('description', $post->description) }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="block font-medium text-gray-700 mb-2">
                    Current Image
                </label>

                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                        class="w-48 h-32 object-cover rounded-lg mb-3">
                @else
                    <p class="text-gray-500 mb-3">
                        No image uploaded.
                    </p>
                @endif

                <label class="block font-medium text-gray-700 mb-2">
                    Upload New Image (Optional)
                </label>

                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3">

                @error('image')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="flex gap-3">

                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                    Update Post
                </button>

                <a href="{{ route('posts.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg">
                    Cancel
                </a>

            </div>

        </form>

    </div>

@endsection
