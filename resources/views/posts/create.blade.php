@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
<div class="card">
    <h2>Create New Post</h2>
    
    <form action="{{ route('posts.store') }}" method="POST" style="margin-top: 20px;">
        @csrf
        
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        
        <div class="form-group">
            <label for="excerpt">Excerpt (optional)</label>
            <textarea id="excerpt" name="excerpt" rows="3">{{ old('excerpt') }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="content">Content *</label>
            <textarea id="content" name="content" rows="10" required>{{ old('content') }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status *</label>
            <select id="status" name="status" required onchange="toggleScheduleDate()">
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>
        
        <div class="form-group" id="scheduled-date" style="display: none;">
            <label for="scheduled_at">Schedule for *</label>
            <input type="datetime-local" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}">
            <small style="display: block; margin-top: 5px; color: #666;">
                Post will be automatically published at this time
            </small>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Create Post</button>
            <a href="{{ route('posts.index') }}" class="btn">Cancel</a>
        </div>
    </form>
</div>

<script>
function toggleScheduleDate() {
    const status = document.getElementById('status').value;
    const scheduleDiv = document.getElementById('scheduled-date');
    const scheduleInput = document.getElementById('scheduled_at');
    
    if (status === 'scheduled') {
        scheduleDiv.style.display = 'block';
        scheduleInput.required = true;
    } else {
        scheduleDiv.style.display = 'none';
        scheduleInput.required = false;
    }
}

document.addEventListener('DOMContentLoaded', toggleScheduleDate);
</script>
@endsection
