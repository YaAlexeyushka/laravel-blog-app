@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
        <div>
            <h2>{{ $post->title }} <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span></h2>
            <div class="post-meta">
                By {{ $post->user->name }} | 
                {{ $post->created_at->format('M d, Y H:i') }} | 
                👁️ {{ $post->views }} views
                @if($post->isPublished())
                    | 📢 Published {{ $post->published_at->diffForHumans() }}
                @endif
                @if($post->isScheduled())
                    | 📅 Scheduled for {{ $post->scheduled_at->format('M d, Y H:i') }}
                @endif
            </div>
        </div>
        <div>
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary btn-sm">Edit</a>
            <a href="{{ route('posts.index') }}" class="btn btn-sm">Back</a>
        </div>
    </div>
    
    @if($post->excerpt)
        <p style="font-style: italic; color: #666; margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-left: 3px solid #007bff;">
            {{ $post->excerpt }}
        </p>
    @endif
    
    <div style="line-height: 1.8;">
        {!! nl2br(e($post->content)) !!}
    </div>
</div>

<div class="card">
    <h3>Comments ({{ $post->approvedComments->count() }})</h3>
    
    <form action="{{ route('comments.store', $post) }}" method="POST" style="margin: 20px 0;">
        @csrf
        <div class="form-group">
            <label for="content">Add your comment</label>
            <textarea id="content" name="content" rows="4" placeholder="Your comment will be reviewed before appearing..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Comment</button>
    </form>
    
    @forelse($post->approvedComments as $comment)
        <div class="comment">
            <div class="comment-meta">
                <strong>{{ $comment->user->name }}</strong> | 
                {{ $comment->created_at->diffForHumans() }}
                @if($comment->isApproved())
                    <span class="badge badge-approved">Approved</span>
                @endif
            </div>
            <p>{{ $comment->content }}</p>
        </div>
    @empty
        <p style="color: #666; margin-top: 20px;">No comments yet. Be the first to comment!</p>
    @endforelse
</div>
@endsection
