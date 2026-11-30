<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = [
            Instructor::create(['name' => 'Sarah Ahmed', 'email' => 'sarah@example.com']),
            Instructor::create(['name' => 'Omar Ali', 'email' => 'omar@example.com']),
            Instructor::create(['name' => 'Mona Khalid', 'email' => 'mona@example.com']),
        ];

        $courses = [
            ['Introduction to Programming', 'Learn programming fundamentals.'],
            ['Web Development', 'Build websites using modern tools.'],
            ['Database Systems', 'Understand relational databases.'],
            ['Software Engineering', 'Study software development processes.'],
            ['Computer Networks', 'Learn networking concepts.'],
            ['Cybersecurity Basics', 'Explore basic security principles.'],
            ['Data Structures', 'Study common data structures.'],
            ['Artificial Intelligence', 'Introduction to AI concepts.'],
            ['Mobile App Development', 'Learn mobile application basics.'],
            ['Human Computer Interaction', 'Study user interface design.'],
        ];

        foreach ($courses as $index => [$title, $description]) {
            Course::create([
                'title' => $title,
                'description' => $description,
                'instructor_id' => $instructors[$index % 3]->id,
            ]);
        }
    }
}