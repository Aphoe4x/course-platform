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

        $this->seedJavascriptCourse($tutor, $student);
        $this->seedApiCourse($tutor);
    }

    private function seedJavascriptCourse(User $tutor, User $student): void
    {
        $course = Course::query()->updateOrCreate(
            ['slug' => 'javascript-interactivity'],
            [
                'user_id' => $tutor->id,
                'title' => 'JavaScript for Interactivity',
                'summary' => 'Add behaviour to a page: events, DOM updates and a small component you can reuse.',
                'description' => 'A hands-on follow-up to the web development course. You will wire up events, update the page from data, and finish with a small component built from scratch — no framework required.',
                'level' => 'beginner',
                'status' => Course::STATUS_PUBLISHED,
                'price' => 0,
            ]
        );

        $lessons = [
            [
                'slug' => 'events-and-the-dom',
                'title' => 'Events and the DOM',
                'summary' => 'Select elements and react to clicks, input and submit events.',
                'content' => 'We start by selecting elements with querySelector, then attach listeners that respond to real user actions. You will see why event delegation keeps long lists manageable.',
                'position' => 1,
                'duration_minutes' => 16,
                'is_free' => true,
            ],
            [
                'slug' => 'updating-the-page',
                'title' => 'Updating the page',
                'summary' => 'Render lists from data and keep the markup in sync.',
                'content' => 'Learn to build DOM nodes from an array, update text safely, and avoid the innerHTML habits that make pages fragile.',
                'position' => 2,
                'duration_minutes' => 22,
                'is_free' => false,
            ],
            [
                'slug' => 'building-a-small-component',
                'title' => 'Building a small component',
                'summary' => 'Package behaviour behind a function with a clear public interface.',
                'content' => 'We finish with a reusable component: one function that takes a root element and data, renders the UI and exposes the few methods the rest of the page needs.',
                'position' => 3,
                'duration_minutes' => 27,
                'is_free' => false,
            ],
        ];

        $models = [];

        foreach ($lessons as $data) {
            $models[$data['slug']] = Lesson::query()->updateOrCreate(
                ['course_id' => $course->id, 'slug' => $data['slug']],
                $data
            );
        }

        $notesPath = 'materials/javascript-interactivity-notes.txt';
        Storage::disk('public')->put($notesPath, "Starter notes\n\n- Select elements before wiring events.\n- Render from data, not from strings.\n- Keep one component per file.\n");

        Material::query()->updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Starter notes'],
            [
                'lesson_id' => $models['events-and-the-dom']->id,
                'file_path' => $notesPath,
                'file_type' => 'txt',
                'size' => Storage::disk('public')->size($notesPath),
            ]
        );

        $quiz = Quiz::query()->updateOrCreate(
            ['course_id' => $course->id, 'title' => 'JavaScript basics quiz'],
            [
                'lesson_id' => $models['events-and-the-dom']->id,
                'description' => 'Two questions on selecting elements and handling events.',
                'pass_mark' => 50,
            ]
        );

        $questions = [
            [
                'question' => 'Which method finds the first element that matches a CSS selector?',
                'options' => [
                    ['text' => 'document.querySelector()', 'correct' => true],
                    ['text' => 'document.getElement()', 'correct' => false],
                    ['text' => 'document.find()', 'correct' => false],
                ],
            ],
            [
                'question' => 'True or false: addEventListener can attach more than one listener to the same element.',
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
            ['enrolled_at' => now()->subDays(2)]
        );

        LessonProgress::query()->updateOrCreate(
            ['lesson_id' => $models['events-and-the-dom']->id, 'user_id' => $student->id],
            ['completed_at' => now()->subDay()]
        );
    }

    private function seedApiCourse(User $tutor): void
    {
        $course = Course::query()->updateOrCreate(
            ['slug' => 'apis-with-laravel'],
            [
                'user_id' => $tutor->id,
                'title' => 'APIs with Laravel',
                'summary' => 'Design, build and test a small JSON API the way a production app would.',
                'description' => 'From resource routes to validation and feature tests, this course walks through the parts of an API that survive contact with real clients. Every lesson ends with something you can run.',
                'level' => 'intermediate',
                'status' => Course::STATUS_PUBLISHED,
                'price' => 0,
            ]
        );

        $lessons = [
            [
                'slug' => 'routes-and-resources',
                'title' => 'Routes and resources',
                'summary' => 'Map HTTP verbs to controller actions and shape the JSON response.',
                'content' => 'We define resource routes, keep controllers thin, and return consistent JSON envelopes so clients know what to expect.',
                'position' => 1,
                'duration_minutes' => 20,
                'is_free' => false,
            ],
            [
                'slug' => 'validation-and-errors',
                'title' => 'Validation and errors',
                'summary' => 'Reject bad input with useful 422 responses.',
                'content' => 'Form requests keep validation out of controllers. We standardise the error shape and make sure clients can show a useful message.',
                'position' => 2,
                'duration_minutes' => 24,
                'is_free' => false,
            ],
            [
                'slug' => 'testing-the-api',
                'title' => 'Testing the API',
                'summary' => 'Cover the happy path and the failure cases with feature tests.',
                'content' => 'We write feature tests for each endpoint, assert status codes and JSON structure, and use factories to keep the tests readable.',
                'position' => 3,
                'duration_minutes' => 18,
                'is_free' => false,
            ],
        ];

        $models = [];

        foreach ($lessons as $data) {
            $models[$data['slug']] = Lesson::query()->updateOrCreate(
                ['course_id' => $course->id, 'slug' => $data['slug']],
                $data
            );
        }

        $pdfPath = 'materials/apis-with-laravel-routes.pdf';
        Storage::disk('public')->put($pdfPath, $this->placeholderPdf());

        Material::query()->updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Route reference'],
            [
                'lesson_id' => $models['routes-and-resources']->id,
                'file_path' => $pdfPath,
                'file_type' => 'pdf',
                'size' => Storage::disk('public')->size($pdfPath),
            ]
        );

        $quiz = Quiz::query()->updateOrCreate(
            ['course_id' => $course->id, 'title' => 'API design quiz'],
            [
                'lesson_id' => $models['validation-and-errors']->id,
                'description' => 'Check the status codes and validation rules from the lessons.',
                'pass_mark' => 60,
            ]
        );

        $questions = [
            [
                'question' => 'Which status code should an API return for invalid input?',
                'options' => [
                    ['text' => '422 Unprocessable Content', 'correct' => true],
                    ['text' => '200 OK', 'correct' => false],
                    ['text' => '301 Moved Permanently', 'correct' => false],
                ],
            ],
            [
                'question' => 'True or false: form requests can keep controllers free of validation rules.',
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
