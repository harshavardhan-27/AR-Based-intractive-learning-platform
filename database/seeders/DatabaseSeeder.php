<?php

namespace Database\Seeders;

use App\Models\ArModel;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'label' => 'Administrator']);
        $studentRole = Role::create(['name' => 'student', 'label' => 'Student']);

        User::create([
            'name' => 'Platform Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $adminRole->id,
        ]);

        User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'role_id' => $studentRole->id,
        ]);

        $courses = collect([
            ['title' => 'Biology of the Human Body', 'slug' => 'biology-human-body', 'subject' => 'Biology', 'description' => 'Explore anatomy, cells, and organs with immersive AR content.', 'hero_color' => '#6d28d9'],
            ['title' => 'Chemistry Atom Explorer', 'slug' => 'chemistry-atom-explorer', 'subject' => 'Chemistry', 'description' => 'Discover atomic structure and molecules with interactive lessons.', 'hero_color' => '#06b6d4'],
            ['title' => 'Astronomy: Solar System', 'slug' => 'astronomy-solar-system', 'subject' => 'Astronomy', 'description' => 'Study planets, stars, and orbital motion with AR support.', 'hero_color' => '#8b5cf6'],
        ]);

        $courses->each(function ($courseData) {
            $course = Course::create($courseData);

            $lesson = Lesson::create([
                'course_id' => $course->id,
                'title' => $courseData['subject'] . ' Intro Lesson',
                'slug' => Str::slug($courseData['title'] . ' intro'),
                'summary' => 'Start your journey with a high-impact overview and interactive AR simulation.',
                'content' => 'This lesson introduces the fundamentals and shows how AR models can help learners visualize core concepts.',
            ]);

            ArModel::create([
                'lesson_id' => $lesson->id,
                'name' => $courseData['subject'] . ' Model',
                'model_key' => match ($courseData['subject']) {
                    'Biology' => 'human-heart',
                    'Chemistry' => 'atom-structure',
                    'Astronomy' => 'solar-system',
                    default => 'science-machine',
                },
                'description' => 'Placeholder AR object for ' . strtolower($courseData['subject']) . ' visualization.',
            ]);

            $quiz = Quiz::create([
                'lesson_id' => $lesson->id,
                'title' => $courseData['subject'] . ' Quick Quiz',
                'instructions' => 'Choose the best answer for each question.',
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => 'What concept does this lesson emphasize?',
                'options' => ['Visual learning', 'Time travel', 'Musical theory', 'Comic books'],
                'answer' => 'Visual learning',
            ]);
        });
    }
}
