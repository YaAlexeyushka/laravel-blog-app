<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class LogPostPublished
{
    public function handle(PostPublished $event): void
    {
        Log::info('Post published', [
            'post_id' => $event->post->id,
            'title' => $event->post->title,
            'published_at' => $event->post->published_at,
        ]);
    }
}
