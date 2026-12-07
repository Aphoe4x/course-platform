<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrolment;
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

        abort_unless(
            $course->isPublished() || ($user !== null && ($user->id === $course->user_id || $user->isAdmin())),
            404
        );

        $course->load([
            'tutor',
            'lessons',
            'materials.lesson',
            'quizzes' => fn ($query) => $query->withCount('questions'),
        ]);

        $enrolment = $user
            ? Enrolment::query()
                ->where('course_id', $course->id)
                ->where('user_id', $user->id)
                ->first()
            : null;

        return view('courses.show', [
            'course' => $course,
            'enrolment' => $enrolment,
            'isOwner' => $user !== null && $user->id === $course->user_id,
            'publishedCount' => $course->tutor->courses()->published()->count(),
        ]);
    }
}
