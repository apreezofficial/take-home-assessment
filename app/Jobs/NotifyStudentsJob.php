<?php

namespace App\Jobs;

use App\Models\CourseMaterial;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class NotifyStudentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $courseMaterial;

    public function __construct(CourseMaterial $courseMaterial)
    {
        $this->courseMaterial = $courseMaterial;
    }

    public function handle()
    {
        $students = Student::whereHas('courses', function ($query) {
            $query->where('id', $this->courseMaterial->course_id);
        })->get();

        Notification::send($students, new \App\Notifications\NewCourseMaterialNotification($this->courseMaterial));
    }
}