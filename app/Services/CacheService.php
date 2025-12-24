<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    public function get($key, $default = null)
    {
        return Cache::get($key, $default);
    }

    public function put($key, $value, $minutes)
    {
        Cache::put($key, $value, $minutes);
    }

    public function forget($key)
    {
        Cache::forget($key);
    }

    public function remember($key, $minutes, \Closure $callback)
    {
        return Cache::remember($key, $minutes, $callback);
    }

    public function tags(array $tags)
    {
        return Cache::tags($tags);
    }

    public function clearTags(array $tags)
    {
        Cache::tags($tags)->flush();
    }
}