<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\PostPublished;
use App\Events\PostUnpublished;
use App\Events\PostScheduled;
use App\Events\CommentCreated;
use App\Events\CommentApproved;
use App\Events\CommentRejected;
use App\Listeners\LogPostPublished;
use App\Listeners\NotifyModeratorsOfNewComment;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostPublished::class => [
            LogPostPublished::class,
        ],
        PostUnpublished::class => [
        ],
        PostScheduled::class => [
        ],
        CommentCreated::class => [
            NotifyModeratorsOfNewComment::class,
        ],
        CommentApproved::class => [
        ],
        CommentRejected::class => [
        ],
    ];

    public function boot(): void
    {
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
