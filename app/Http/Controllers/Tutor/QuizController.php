<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\QuizRequest;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function create(Course $course): View
    {
        $this->authorize('update', $course);

        return view('tutor.quizzes.create', [
            'course' => $course,
            'lessons' => $course->lessons()->get(),
        ]);
    }

    public function store(QuizRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validated();
        $lessonId = $this->validatedLessonId($course, $validated['lesson_id'] ?? null);

        $quiz = $course->quizzes()->create([
            'lesson_id' => $lessonId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'pass_mark' => $validated['pass_mark'],
        ]);

        return redirect()
            ->route('tutor.quizzes.edit', $quiz)
            ->with('status', 'Quiz created. Add its first question below.');
    }

    public function edit(Quiz $quiz): View
    {
        $this->authorize('update', $quiz->course);

        $quiz->load(['questions', 'course']);

        return view('tutor.quizzes.edit', [
            'quiz' => $quiz,
            'course' => $quiz->course,
            'lessons' => $quiz->course->lessons()->get(),
        ]);
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz->course);

        $validated = $request->validated();
        $lessonId = $this->validatedLessonId($quiz->course, $validated['lesson_id'] ?? null);

        $quiz->update([
            'lesson_id' => $lessonId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'pass_mark' => $validated['pass_mark'],
        ]);

        return redirect()
            ->route('tutor.quizzes.edit', $quiz)
            ->with('status', 'Quiz details saved.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $course = $quiz->course;

        $this->authorize('update', $course);

        $title = $quiz->title;
        $quiz->delete();

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', '“'.$title.'” was deleted.');
    }

    private function validatedLessonId(Course $course, mixed $lessonId): ?int
    {
        if ($lessonId === null || $lessonId === '') {
            return null;
        }

        $lessonId = (int) $lessonId;

        abort_unless(
            $course->lessons()->whereKey($lessonId)->exists(),
            422,
            'That lesson does not belong to this course.'
        );

        return $lessonId;
    }
}
