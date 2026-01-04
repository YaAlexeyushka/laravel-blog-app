<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use Illuminate\Support\Facades\Log;

class NotifyModeratorsOfNewComment
{
    public function handle(CommentCreated $event): void
    {
        Log::info('New comment awaiting moderation', [
            'comment_id' => $event->comment->id,
            'post_id' => $event->comment->post_id,
            'user_id' => $event->comment->user_id,
        ]);
    }
}
