# CoursePlatform — project brief (for Claude)

## What we are building

A web platform where **tutors** create and publish courses, and **students** enrol,
watch lessons, download study materials and take quizzes.

The product must be a real, working Laravel application — not a mockup. Every
screen must be backed by real routes, controllers, database tables and validation.

## Stack (fixed)

- PHP 8.2, Laravel 12 (installed at `C:\xampp\htdocs\course-platform`)
- Blade templates, plain CSS in `public/css/app.css` (no JS bundler required)
- SQLite by default (Laravel's default), MySQL-compatible migrations
- Local file storage for videos and study materials (`storage/app/public`)
- Pest/PHPUnit feature tests for the critical paths

Do **not** add paid services, external APIs, cloud storage SDKs or auth SaaS.
Video hosting is a local upload; no third-party player is required — use a native
`<video>` element.

## Roles

| Role | Can do |
|---|---|
| Guest | Browse published courses, course detail pages, register/login |
| Student | Enrol, watch lessons, download materials, take quizzes, see own progress |
| Tutor | Everything a student can do, plus create/edit/publish courses, add lessons, upload videos and materials, build quizzes, see enrolled students |
| Admin | (stretch) manage users and unpublish courses |

A user is a student by default. A "Become a tutor" action upgrades the role
(or we assign it at registration with a role selector).

## Core features (in priority order)

1. **Auth** — register, login, logout, password hashing, validation, session auth.
2. **Course catalogue** — public list of published courses with search by title.
3. **Tutor course management** — create, edit, delete, publish/unpublish; cover image.
4. **Lessons** — ordered lessons inside a course; title, summary, text content,
   optional video upload (`mp4/webm/mov`, validated), free-preview flag.
5. **Study materials** — per course or per lesson uploads (PDF, DOCX, PPTX, ZIP);
   students download them only if enrolled.
6. **Quizzes** — a quiz belongs to a course (optionally a lesson); multiple-choice
   and true/false questions with one correct option; auto-grading on submit; pass mark.
7. **Enrolment** — one-click enrol; students see "My learning"; unenrol allowed.
8. **Progress** — mark a lesson complete; show % complete per course.
9. **Dashboards** — tutor: my courses + stats; student: enrolled courses + progress.
10. **Design system** — see below.

## Data model

- `users` — name, email, password, role (`student|tutor|admin`), bio, avatar
- `courses` — user_id (tutor), title, slug, summary, description, cover_image,
  level (`beginner|intermediate|advanced`), status (`draft|published`), price (decimal, default 0)
- `lessons` — course_id, title, slug, summary, content, video_path, position,
  duration_minutes, is_free
- `materials` — course_id, lesson_id (nullable), title, file_path, file_type, size
- `quizzes` — course_id, lesson_id (nullable), title, description, pass_mark
- `questions` — quiz_id, question, type (`multiple_choice|true_false`), options (JSON), position
- `quiz_attempts` — quiz_id, user_id, score, total, passed, answers (JSON), completed_at
- `enrolments` — course_id, user_id, enrolled_at, completed_at; unique pair
- `lesson_progress` — lesson_id, user_id, completed_at; unique pair

Use foreign keys with cascade deletes, indexes on slugs and lookups, and
`decimal(10,2)` for price.

## Design language (fixed)

- Canvas `#f5f5f5`, cards white, borders `#e8e8e8`, one blue accent `#0972d5`
- Generous whitespace, 14–16px body text, clear hierarchy, no gradients
- Rounded corners 10–12px, subtle shadow only on hover/elevation
- Buttons: solid blue primary, white/outline secondary, red destructive
- Forms: labels above inputs, visible focus ring in accent blue, inline errors
- Responsive from 360px to 1440px

## Rules

- Commit in **small batches**, one feature group per commit; never one giant commit.
- Commit messages: conventional prefixes (`chore:`, `feat:`, `fix:`, `test:`, `docs:`).
- Never mention "ziki" or "ziki.dev" anywhere in the repo or commit messages.
- No fabricated features: if something is not built, it does not appear in the UI.
- Seed data must be clearly fake/demo (tutor@example.com / student@example.com).
- Validate every upload (mime, size) and authorise every tutor action
  (`$this->authorize` or policy checks) — a tutor can only edit their own course.
- Keep the code readable: form requests or inline validation, resourceful controllers,
  named routes, relationships on models, `route()` in views (no hard-coded URLs).

## Acceptance criteria

- `php artisan migrate:fresh --seed` produces a working demo with a tutor, a student,
  one published course with two lessons (one with video), one material, one quiz.
- A guest can register, browse, enrol, watch, download, take the quiz, and see progress.
- A tutor can log in, create a course, add a lesson with video, upload a material,
  build a quiz, publish the course, and see it in the catalogue.
- Unauthorised edits return 403; validation errors are shown inline.
- Feature tests cover: auth, course CRUD authorisation, lesson upload, enrolment,
  quiz grading, and progress.

## Working agreement

Build in this order, committing after each:

1. Scaffold + brief
2. Schema + models + factories/seeders
3. Auth + layout/design system
4. Course catalogue + course detail
5. Tutor course/lesson/material management
6. Quizzes (build + take + grade)
7. Enrolment + progress + dashboards
8. Tests, seed polish, README
