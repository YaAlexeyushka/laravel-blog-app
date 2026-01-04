<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Publish all scheduled posts that are ready';

    public function handle()
    {
        $posts = Post::readyToPublish()->get();

        if ($posts->isEmpty()) {
            $this->info('No posts ready to publish.');
            return 0;
        }

        $count = 0;
        foreach ($posts as $post) {
            $post->publish();
            $this->info("Published: {$post->title}");
            $count++;
        }

        $this->info("Total posts published: {$count}");

        return 0;
    }
}
