@extends('layouts.app')

@section('title', 'Moderate Comments')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Moderate Comments</h2>
    <span class="badge badge-pending" style="font-size: 16px; padding: 8px 15px;">
        {{ $comments->total() }} pending
    </span>
</div>

@forelse($comments as $comment)
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div style="flex: 1;">
                <div style="margin-bottom: 10px;">
                    <strong>Post:</strong> 
                    <a href="{{ route('posts.show', $comment->post) }}" style="color: #007bff;">
                        {{ $comment->post->title }}
                    </a>
                </div>
                
                <div class="comment-meta">
                    <strong>{{ $comment->user->name }}</strong> | 
                    {{ $comment->created_at->diffForHumans() }} |
                    <span class="badge badge-{{ $comment->status }}">{{ ucfirst($comment->status) }}</span>
                </div>
                
                <p style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-left: 3px solid #007bff;">
                    {{ $comment->content }}
                </p>
            </div>
            
            <div style="margin-left: 20px; display: flex; flex-direction: column; gap: 5px;">
                @if($comment->isPending())
                    <form action="{{ route('comments.approve', $comment) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">✓ Approve</button>
                    </form>
                    
                    <form action="{{ route('comments.reject', $comment) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">✗ Reject</button>
                    </form>
                @endif
                
                <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete this comment?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="card">
        <p style="text-align: center; color: #666;">
            🎉 No comments pending moderation!
        </p>
    </div>
@endforelse

<div style="margin-top: 20px;">
    {{ $comments->links() }}
</div>
@endsection
