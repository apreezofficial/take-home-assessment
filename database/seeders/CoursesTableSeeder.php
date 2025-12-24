<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoursesTableSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            [
                'title' => 'Introduction to Computer Science',
                'description' => 'Learn the basics of computer science.',
                'instructor_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Advanced Mathematics',
                'description' => 'Dive deep into advanced mathematical concepts.',
                'instructor_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Web Development Bootcamp',
                'description' => 'Become a full-stack web developer.',
                'instructor_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Data Science and Machine Learning',
                'description' => 'Explore data science techniques and machine learning algorithms.',
                'instructor_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Digital Marketing Strategies',
                'description' => 'Learn effective digital marketing strategies.',
                'instructor_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('courses')->insert($courses);
    }
}