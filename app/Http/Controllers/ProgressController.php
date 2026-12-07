<?php

namespace App\Http\Controllers;

use App\Models\Enrolment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function store(Request $request, Lesson $lesson): RedirectResponse
    {
        $enrolment = $this->enrolmentOrAbort($request, $lesson);

        LessonProgress::query()->updateOrCreate(
            ['lesson_id' => $lesson->id, 'user_id' => $request->user()->id],
            ['completed_at' => now()],
        );

        $this->syncCompletion($enrolment);

        return back()->with('status', 'Lesson marked complete.');
    }

    public function destroy(Request $request, Lesson $lesson): RedirectResponse
    {
        $enrolment = $this->enrolmentOrAbort($request, $lesson);

        LessonProgress::query()
            ->where('lesson_id', $lesson->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        $this->syncCompletion($enrolment);

        return back()->with('status', 'Lesson marked as not complete.');
    }

    private function enrolmentOrAbort(Request $request, Lesson $lesson): Enrolment
    {
        $enrolment = Enrolment::query()
            ->where('course_id', $lesson->course_id)
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($enrolment !== null, 403, 'Enrol in this course to track your progress.');

        return $enrolment;
    }

    private function syncCompletion(Enrolment $enrolment): void
    {
        $lessonIds = $enrolment->course->lessons()->pluck('id');
        $total = $lessonIds->count();

        $completed = LessonProgress::query()
            ->where('user_id', $enrolment->user_id)
            ->whereIn('lesson_id', $lessonIds)
            ->count();

        $enrolment->update([
            'completed_at' => $total > 0 && $completed >= $total
                ? ($enrolment->completed_at ?? now())
                : null,
        ]);
    }
}
