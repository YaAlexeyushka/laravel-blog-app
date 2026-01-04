<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $userId = Auth::id();
        
        if (!$userId) {
            $user = User::first();
            if (!$user) {
                $user = User::create([
                    'name' => 'Default User',
                    'email' => 'user@example.com',
                    'password' => bcrypt('password'),
                ]);
            }
            $userId = $user->id;
        }

        $validated['user_id'] = $userId;
        $validated['post_id'] = $post->id;

        Comment::create($validated);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Comment submitted for moderation!');
    }

    public function moderate()
    {
        $comments = Comment::with(['post', 'user'])
            ->pending()
            ->latest()
            ->paginate(20);

        return view('comments.moderate', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $userId = Auth::id() ?? User::first()->id;
        $comment->approve($userId);

        return redirect()->back()
            ->with('success', 'Comment approved!');
    }

    public function reject(Comment $comment)
    {
        $userId = Auth::id() ?? User::first()->id;
        $comment->reject($userId);

        return redirect()->back()
            ->with('success', 'Comment rejected!');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->back()
            ->with('success', 'Comment deleted!');
    }
}