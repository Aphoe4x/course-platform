<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $tutor = User::query()->updateOrCreate(
            ['email' => 'tutor@example.com'],
            [
                'name' => 'Demo Tutor',
                'password' => Hash::make('password'),
                'role' => User::ROLE_TUTOR,
                'bio' => 'Front-end tutor who teaches practical, project-based courses.',
            ]
        );

        $student = User::query()->updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
            ]
        );

        $course = Course::query()->updateOrCreate(
            ['slug' => 'practical-web-development'],
            [
                'user_id' => $tutor->id,
                'title' => 'Practical Web Development',
                'summary' => 'Build and ship your first responsive website with HTML, CSS and JavaScript.',
                'description' => 'A short, project-based course that takes you from an empty folder to a published web page. You will write semantic HTML, style it with modern CSS and add a little JavaScript for interactivity.',
                'level' => 'beginner',
                'status' => Course::STATUS_PUBLISHED,
                'price' => 0,
            ]
        );

        $lessonOne = Lesson::query()->updateOrCreate(
            ['course_id' => $course->id, 'slug' => 'html-foundations'],
            [
                'title' => 'HTML foundations',
                'summary' => 'Structure a page with headings, lists, links and images.',
                'content' => 'In this lesson we build the skeleton of a page. You will learn how elements nest, why semantic tags matter for accessibility, and how to link pages together.',
                'position' => 1,
                'duration_minutes' => 18,
                'is_free' => true,
            ]
        );

        $lessonTwo = Lesson::query()->updateOrCreate(
            ['course_id' => $course->id, 'slug' => 'styling-with-css'],
            [
                'title' => 'Styling with CSS',
                'summary' => 'Use layout, colour and spacing to make the page readable.',
                'content' => 'We move from plain markup to a page that looks intentional: a centred layout, consistent spacing, readable type and one accent colour used with restraint.',
                'position' => 2,
                'duration_minutes' => 24,
                'is_free' => false,
            ]
        );

        $path = 'materials/practical-web-development-checklist.pdf';
        Storage::disk('public')->put($path, $this->placeholderPdf());

        Material::query()->updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Project checklist'],
            [
                'lesson_id' => $lessonOne->id,
                'file_path' => $path,
                'file_type' => 'pdf',
                'size' => Storage::disk('public')->size($path),
            ]
        );

        $quiz = Quiz::query()->updateOrCreate(
            ['course_id' => $course->id, 'title' => 'HTML foundations quiz'],
            [
                'lesson_id' => $lessonOne->id,
                'description' => 'Three quick questions to check the basics before moving on.',
                'pass_mark' => 60,
            ]
        );

        $questions = [
            [
                'question' => 'Which element is the correct container for the main content of a page?',
                'options' => [
                    ['text' => '<main>', 'correct' => true],
                    ['text' => '<div>', 'correct' => false],
                    ['text' => '<section>', 'correct' => false],
                ],
            ],
            [
                'question' => 'What does the alt attribute on an image do?',
                'options' => [
                    ['text' => 'Describes the image for screen readers and when it fails to load', 'correct' => true],
                    ['text' => 'Sets the image width', 'correct' => false],
                    ['text' => 'Adds a tooltip only', 'correct' => false],
                ],
            ],
            [
                'question' => 'True or false: every page should have exactly one <h1>.',
                'type' => Question::TYPE_TRUE_FALSE,
                'options' => [
                    ['text' => 'True', 'correct' => true],
                    ['text' => 'False', 'correct' => false],
                ],
            ],
        ];

        foreach ($questions as $index => $data) {
            Question::query()->updateOrCreate(
                ['quiz_id' => $quiz->id, 'question' => $data['question']],
                [
                    'type' => $data['type'] ?? Question::TYPE_MULTIPLE_CHOICE,
                    'options' => $data['options'],
                    'position' => $index + 1,
                ]
            );
        }

        Enrolment::query()->updateOrCreate(
            ['course_id' => $course->id, 'user_id' => $student->id],
            ['enrolled_at' => now()->subDays(3)]
        );

        LessonProgress::query()->updateOrCreate(
            ['lesson_id' => $lessonOne->id, 'user_id' => $student->id],
            ['completed_at' => now()->subDay()]
        );

        Course::query()->updateOrCreate(
            ['slug' => 'advanced-laravel-patterns'],
            [
                'user_id' => $tutor->id,
                'title' => 'Advanced Laravel Patterns',
                'summary' => 'A draft course showing what a tutor sees before publishing.',
                'description' => 'Still being written.',
                'level' => 'advanced',
                'status' => Course::STATUS_DRAFT,
                'price' => 0,
            ]
        );
    }

    private function placeholderPdf(): string
    {
        return "%PDF-1.4\n"
            ."1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
            ."2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            ."3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 300 300]>>endobj\n"
            ."trailer<</Root 1 0 R>>\n"
            ."%%EOF\n";
    }
}
