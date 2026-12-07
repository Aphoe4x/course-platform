# CoursePlatform

An online course platform built with Laravel. Tutors publish video lessons, study materials and auto-graded quizzes; students enrol, watch lessons, track their progress and take quizzes — all without a payment provider, cloud storage or any external API.

The interface is a small, deliberate design system: an `#f5f5f5` canvas, white cards, `#e8e8e8` borders and one blue accent (`#0972d5`).

## What it does

**For students**

- Browse a searchable catalogue of published courses.
- Open free preview lessons without an account.
- Enrol for free and keep access to a course even if the tutor unpublishes it later.
- Watch lessons with the native HTML video player and read the lesson notes.
- Download study materials attached to the course or to a single lesson.
- Mark lessons complete and watch the course progress bar fill up.
- Take quizzes as many times as they like, then review every answer against the correct one.
- See every enrolled course, with progress, on **My learning**.

**For tutors**

- Create, edit, publish and unpublish courses.
- Add lessons in order, with an optional MP4/WebM/MOV video and written notes.
- Upload PDF, DOC, DOCX, PPT, PPTX, ZIP or TXT study materials.
- Build quizzes with multiple-choice or true/false questions and a pass mark.
- See enrolment counts and quiz question counts in the teaching workspace.
- All course content is owned per tutor: permissions are enforced with a policy, not just hidden links.

## Stack

- PHP 8.2 and Laravel 12
- Blade templates with plain CSS (no JS bundler)
- SQLite by default (any Laravel-supported database works)
- Session authentication written in the app — no starter kit, no external auth service
- Local filesystem disk for covers, videos and materials
- Pest/PHPUnit feature tests

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open <http://127.0.0.1:8000>.

### Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Tutor | `tutor@example.com` | `password` |
| Student | `student@example.com` | `password` |

The seeder creates three published courses, one draft, lessons, study materials, quizzes and a partially completed enrolment for the demo student.

## Tests

```bash
php artisan test
```

The suite covers registration and login, the public catalogue, enrolment, tutor ownership rules, file uploads and download permissions, lesson access, progress tracking and quiz grading.

## Project layout

```
app/Http/Controllers          Public, learning and tutor controllers
app/Http/Requests/Tutor       Validated form requests for tutor content
app/Http/Middleware           EnsureUserIsTutor
app/Models                    Course, Lesson, Material, Quiz, Question, ...
app/Policies                  CoursePolicy
database/migrations           Courses, lessons, materials, quizzes, attempts, enrolments
database/seeders              DemoSeeder
resources/views               Blade pages for catalogue, learning and teaching
public/css/app.css            The whole design system
tests/Feature                 Feature coverage for every flow above
```

## Notes

- Every course is free. The schema keeps a `price` column and the detail page renders it, but no checkout or payment gateway is included.
- Uploads are stored on the local `public` disk and served from `public/storage`; there is no cloud SDK.
- Videos are rendered with a plain `<video>` element, so no player library is required.
- Quizzes are graded on the server; correct answers are never sent to the browser before submission.
