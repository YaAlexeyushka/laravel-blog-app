<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'required|in:draft,scheduled,published',
            'scheduled_at' => 'nullable|date|after:now',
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

$post = Post::create($validated);

        if ($validated['status'] === 'scheduled' && $validated['scheduled_at']) {
            $post->schedule($validated['scheduled_at']);
        } elseif ($validated['status'] === 'published') {
            $post->publish();
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post created successfully!');
    }

    public function show(Post $post)
    {
        $post->load(['user', 'approvedComments.user']);
        $post->increment('views');

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'status' => 'required|in:draft,scheduled,published',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $post->update($validated);

        if ($validated['status'] === 'scheduled' && $validated['scheduled_at']) {
            $post->schedule($validated['scheduled_at']);
        } elseif ($validated['status'] === 'published' && !$post->isPublished()) {
            $post->publish();
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }

    public function publish(Post $post)
    {
        $post->publish();

        return redirect()->back()
            ->with('success', 'Post published successfully!');
    }

    public function unpublish(Post $post)
    {
        $post->unpublish();

        return redirect()->back()
            ->with('success', 'Post unpublished successfully!');
    }
}
