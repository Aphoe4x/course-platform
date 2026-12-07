<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $courses = Course::query()
            ->published()
            ->with('tutor')
            ->withCount('lessons')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('summary', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('courses.index', [
            'courses' => $courses,
            'search' => $search,
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        $user = $request->user();

        $enrolment = $user
            ? Enrolment::query()
                ->where('course_id', $course->id)
                ->where('user_id', $user->id)
                ->first()
            : null;

        $isOwner = $user !== null && $user->id === $course->user_id;

        abort_unless(
            $course->isPublished() || $isOwner || $enrolment !== null || ($user?->isAdmin() ?? false),
            404
        );

        $course->load([
            'tutor',
            'lessons',
            'materials.lesson',
            'quizzes' => fn ($query) => $query->withCount('questions'),
        ]);

        $completedLessonIds = [];

        if ($user !== null && $enrolment !== null) {
            $completedLessonIds = LessonProgress::query()
                ->where('user_id', $user->id)
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->pluck('lesson_id')
                ->all();
        }

        $nextLesson = $course->lessons->first(
            fn (Lesson $lesson) => ! in_array($lesson->id, $completedLessonIds, true)
        );

        return view('courses.show', [
            'course' => $course,
            'enrolment' => $enrolment,
            'isOwner' => $isOwner,
            'publishedCount' => $course->tutor->courses()->published()->count(),
            'completedLessonIds' => $completedLessonIds,
            'nextLesson' => $nextLesson,
        ]);
    }
}
