<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subject_seed = [
            ['id' => 1, 'subject_code' => 'CS101', 'subject_name' => 'Introduction to Programming', 'lecturer_name' => 'Dr. Ahmad Faiz'],
            ['id' => 2, 'subject_code' => 'CS102', 'subject_name' => 'Database Systems', 'lecturer_name' => 'Ms. Nurul Aini'],
            ['id' => 3, 'subject_code' => 'CS201', 'subject_name' => 'Computer Networks', 'lecturer_name' => 'Mr. Hafiz Rahman'],
            ['id' => 4, 'subject_code' => 'CS202', 'subject_name' => 'Web Development', 'lecturer_name' => 'Dr. Kartini Ismail'],
            ['id' => 5, 'subject_code' => 'CS301', 'subject_name' => 'Software Engineering', 'lecturer_name' => 'Prof. Azlan Mahmud'],
        ];

        foreach ($subject_seed as $data) {
            Subject::firstOrCreate($data);
        }

    }
}
