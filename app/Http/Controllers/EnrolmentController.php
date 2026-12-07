<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrolmentController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->isPublished(), 404);

        abort_if(
            $course->user_id === $request->user()->id,
            403,
            'You cannot enrol in a course you teach.'
        );

        $enrolment = $course->enrolments()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['enrolled_at' => now()],
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('status', $enrolment->wasRecentlyCreated
                ? 'You are enrolled in '.$course->title.'.'
                : 'You are already enrolled in this course.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $request->user()
            ->enrolments()
            ->where('course_id', $course->id)
            ->delete();

        return redirect()
            ->route('courses.show', $course)
            ->with('status', 'You have left '.$course->title.'.');
    }
}
