<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentsTableSeeder extends Seeder
{
    public function run()
    {
        $students = [];

        for ($i = 1; $i <= 100; $i++) {
            $students[] = [
                'name' => 'Student ' . $i,
                'email' => 'student' . $i . '@example.com',
                'password' => bcrypt('password'), // Default password
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('students')->insert($students);
    }
}