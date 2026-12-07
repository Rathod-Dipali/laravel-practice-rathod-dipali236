<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Store a new comment
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $post->comments()->make([
            'body' => $validated['body'],
        ]);

        $comment->user()->associate($request->user());

        $comment->save();

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Comment added successfully.');
    }

    // Update an existing comment
    public function update(Request $request, Post $post, Comment $comment)
    {
        $this->authorizeComment($post, $comment);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update($validated);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Comment updated successfully.');
    }

    // Delete a comment
    public function destroy(Post $post, Comment $comment)
    {
        $this->authorizeComment($post, $comment);

        $comment->delete();

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Comment deleted successfully.');
    }

    // Check whether the comment belongs to the post and current user
    private function authorizeComment(Post $post, Comment $comment): void
    {
        abort_unless($comment->post_id === $post->id, 404);

        abort_unless($comment->user_id === auth()->id(), 403);
    }
}
