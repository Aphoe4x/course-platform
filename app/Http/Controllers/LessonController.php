<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson): View
    {
        abort_unless($lesson->course_id === $course->id, 404);

        $user = $request->user();

        $enrolment = $user
            ? Enrolment::query()
                ->where('course_id', $course->id)
                ->where('user_id', $user->id)
                ->first()
            : null;

        $isOwner = $user !== null && $user->id === $course->user_id;
        $isAdmin = $user?->isAdmin() ?? false;

        abort_unless($course->isPublished() || $enrolment !== null || $isOwner || $isAdmin, 404);

        abort_unless($lesson->is_free || $enrolment !== null || $isOwner || $isAdmin, 403,
            'Enrol in this course to open the lesson.');

        $course->load('lessons');
        $lesson->load('materials');

        $lessons = $course->lessons->values();
        $index = $lessons->search(fn (Lesson $item) => $item->id === $lesson->id);

        $completedLessonIds = [];

        if ($user !== null && $enrolment !== null) {
            $completedLessonIds = LessonProgress::query()
                ->where('user_id', $user->id)
                ->whereIn('lesson_id', $lessons->pluck('id'))
                ->pluck('lesson_id')
                ->all();
        }

        $lessonQuizzes = Quiz::query()
            ->where('course_id', $course->id)
            ->where('lesson_id', $lesson->id)
            ->withCount('questions')
            ->get();

        return view('lessons.show', [
            'course' => $course,
            'lesson' => $lesson,
            'lessons' => $lessons,
            'enrolment' => $enrolment,
            'isOwner' => $isOwner,
            'completedLessonIds' => $completedLessonIds,
            'lessonQuizzes' => $lessonQuizzes,
            'previousLesson' => $index !== false && $index > 0 ? $lessons->get($index - 1) : null,
            'nextLesson' => $index !== false ? $lessons->get($index + 1) : null,
        ]);
    }
}
