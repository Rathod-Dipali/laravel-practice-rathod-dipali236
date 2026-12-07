@extends('layout.app')

@section('title', $post->title)

@section('content')

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">

        @if ($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full max-h-96 object-cover">
        @endif

        <div class="p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                {{ $post->title }}
            </h1>

            <p class="text-sm text-gray-500 mb-6">
                Written by {{ $post->user->name }}
                |
                {{ $post->created_at->format('d M Y') }}
            </p>

            <div class="text-gray-700 leading-8 whitespace-pre-line">
                {{ $post->description }}
            </div>

            {{-- Comments Section --}}
            <div class="max-w-4xl mx-auto mt-10">

                <h2 class="text-2xl font-bold mb-6">
                    Comments ({{ $post->comments->count() }})
                </h2>

                {{-- Add Comment Form --}}
                <div class="bg-white shadow rounded-lg p-5 mb-8">

                    <form action="{{ route('comments.store', $post) }}" method="POST">

                        @csrf

                        <label class="block font-medium mb-2">
                            Write a comment
                        </label>

                        <textarea name="body" rows="3" placeholder="Write your comment..."
                            class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500" required>{{ old('body') }}</textarea>

                        @error('body')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                        <button type="submit" class="mt-3 bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                            Add Comment
                        </button>

                    </form>
                </div>

                {{-- Display Comments --}}
                <div class="space-y-5">

                    @forelse($post->comments as $comment)
                        <div class="bg-white shadow rounded-lg p-5">

                            <div class="flex justify-between items-center">

                                <div>
                                    <h3 class="font-semibold text-gray-800">
                                        {{ $comment->user->name }}
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        {{ $comment->created_at->format('d M Y, h:i A') }}
                                    </p>
                                </div>

                            </div>

                            <p class="mt-3 text-gray-700 whitespace-pre-line">
                                {{ $comment->body }}
                            </p>

                            {{-- Edit and Delete Buttons --}}
                            @if (auth()->id() === $comment->user_id)
                                <div class="flex gap-3 mt-4">

                                    <button type="button"
                                        onclick="document.getElementById('edit-comment-{{ $comment->id }}').classList.toggle('hidden')"
                                        class="text-blue-600 hover:underline">
                                        Edit
                                    </button>

                                    <form action="{{ route('comments.destroy', [$post, $comment]) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this comment?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 hover:underline">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                                {{-- Edit Comment Form --}}
                                <form id="edit-comment-{{ $comment->id }}"
                                    action="{{ route('comments.update', [$post, $comment]) }}" method="POST"
                                    class="hidden mt-4">

                                    @csrf
                                    @method('PUT')

                                    <textarea name="body" rows="3" class="w-full border rounded-lg p-3" required>{{ $comment->body }}</textarea>

                                    <button type="submit" class="mt-2 bg-green-600 text-white px-4 py-2 rounded">
                                        Update Comment
                                    </button>

                                </form>
                            @endif

                        </div>

                    @empty

                        <p class="text-gray-500">
                            No comments yet. Be the first to comment!
                        </p>
                    @endforelse

                </div>

            </div>

            <div class="border-t mt-8 pt-5 flex justify-between">

                <a href="{{ route('posts.index') }}" class="text-indigo-600 font-semibold hover:underline">
                    ← Back to Posts
                </a>

                @if ($post->user_id === auth()->id())
                    <a href="{{ route('posts.edit', $post) }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg">
                        Edit Post
                    </a>
                @endif

            </div>

        </div>

    </div>

@endsection
