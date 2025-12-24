<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CacheClearTags extends Command
{
    protected $signature = 'cache:clear-tags {tags*}';
    protected $description = 'Clear specified cache tags';

    public function handle()
    {
        $tags = $this->argument('tags');

        foreach ($tags as $tag) {
            Cache::tags($tag)->flush();
            $this->info("Cleared cache for tag: {$tag}");
        }

        return 0;
    }
}