<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Repositories\CachedCourseRepository;

class CacheWarmCourses extends Command
{
    protected $signature = 'cache:warm-courses';
    protected $description = 'Warm up the cache for popular courses';

    protected $courseRepository;

    public function __construct(CachedCourseRepository $courseRepository)
    {
        parent::__construct();
        $this->courseRepository = $courseRepository;
    }

    public function handle()
    {
        $this->info('Warming up cache for popular courses...');

        $popularCourses = $this->courseRepository->getPopularCourses();

        foreach ($popularCourses as $course) {
            Cache::tags(['course.' . $course->id . '.details'])->rememberForever('course.' . $course->id . '.details', function () use ($course) {
                return $course;
            });

            Cache::tags(['course.' . $course->id . '.stats'])->rememberForever('course.' . $course->id . '.stats', function () use ($course) {
                return $course->enrollment_count;
            });

            $this->info('Cached course: ' . $course->name);
        }

        $this->info('Cache warming completed.');
    }
}