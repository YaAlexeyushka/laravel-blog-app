@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>All Posts</h2>
    <a href="{{ route('posts.create') }}" class="btn btn-primary">Create New Post</a>
</div>

@forelse($posts as $post)
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div style="flex: 1;">
                <h3>
                    <a href="{{ route('posts.show', $post) }}" style="color: #333; text-decoration: none;">
                        {{ $post->title }}
                    </a>
                    <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                </h3>
                <div class="post-meta">
                    By {{ $post->user->name }} | 
                    {{ $post->created_at->diffForHumans() }} | 
                    👁️ {{ $post->views }} views | 
                    💬 {{ $post->comments_count }} comments
                    @if($post->isScheduled())
                        | 📅 Scheduled for {{ $post->scheduled_at->format('M d, Y H:i') }}
                    @endif
                    @if($post->isPublished())
                        | 📢 Published {{ $post->published_at->diffForHumans() }}
                    @endif
                </div>
                <p style="margin-top: 10px; color: #666;">{{ $post->excerpt }}</p>
            </div>
            <div style="margin-left: 20px;">
                @if($post->isDraft() || $post->isScheduled())
                    <form action="{{ route('posts.publish', $post) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Publish</button>
                    </form>
                @endif
                
                @if($post->isPublished())
                    <form action="{{ route('posts.unpublish', $post) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm">Unpublish</button>
                    </form>
                @endif
                
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary btn-sm">Edit</a>
                
                <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="card">
        <p>No posts yet. <a href="{{ route('posts.create') }}">Create your first post!</a></p>
    </div>
@endforelse

<div style="margin-top: 20px;">
    {{ $posts->links() }}
</div>
@endsection
