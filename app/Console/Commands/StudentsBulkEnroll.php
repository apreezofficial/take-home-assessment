<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class StudentsBulkEnroll extends Command
{
    protected $signature = 'students:bulk-enroll {csv_path}';
    protected $description = 'Enroll students in courses from a CSV file';

    public function handle()
    {
        $csvPath = $this->argument('csv_path');

        if (!file_exists($csvPath) || !is_readable($csvPath)) {
            $this->error("File does not exist or is not readable: $csvPath");
            return 1;
        }

        $data = array_map('str_getcsv', file($csvPath));
        $header = array_shift($data);
        $enrollments = [];

        foreach ($data as $row) {
            $enrollmentData = array_combine($header, $row);
            $enrollments[] = [
                'student_email' => $enrollmentData['student_email'],
                'course_code' => $enrollmentData['course_code'],
                'semester' => $enrollmentData['semester'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('enrollments')->insert($enrollments);
        $this->info('Students enrolled successfully.');

        return 0;
    }
}