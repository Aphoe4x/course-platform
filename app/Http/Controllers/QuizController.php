<?php

namespace App\Http\Controllers;

use App\Models\Enrolment;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Request $request, Quiz $quiz): View
    {
        $user = $request->user();
        $course = $quiz->course;

        $enrolment = $this->enrolmentFor($user->id, $course->id);
        $isOwner = $user->id === $course->user_id || $user->isAdmin();

        abort_unless($course->isPublished() || $enrolment !== null || $isOwner, 404);
        abort_unless($enrolment !== null || $isOwner, 403, 'Enrol in this course to take the quiz.');

        $quiz->load(['course.tutor', 'lesson', 'questions']);

        $attempts = $quiz->attempts()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('quizzes.show', [
            'quiz' => $quiz,
            'course' => $course,
            'attempts' => $attempts,
            'bestPercent' => $attempts->max(fn ($attempt) => $attempt->percentage()),
            'isOwner' => $isOwner,
        ]);
    }

    public function submit(Request $request, Quiz $quiz): RedirectResponse
    {
        $user = $request->user();
        $course = $quiz->course;

        $enrolment = $this->enrolmentFor($user->id, $course->id);
        $isOwner = $user->id === $course->user_id || $user->isAdmin();

        abort_unless($course->isPublished() || $enrolment !== null || $isOwner, 404);
        abort_unless($enrolment !== null || $isOwner, 403, 'Enrol in this course to take the quiz.');

        $questions = $quiz->questions()->get();

        if ($questions->isEmpty()) {
            return redirect()
                ->route('quizzes.show', $quiz)
                ->withErrors(['quiz' => 'This quiz has no questions yet.']);
        }

        $request->validate([
            'answers' => ['array'],
            'answers.*' => ['nullable', 'integer', 'min:0', 'max:20'],
        ]);

        $given = $request->input('answers', []);
        $score = 0;
        $review = [];

        foreach ($questions as $question) {
            $selected = array_key_exists($question->id, $given) && $given[$question->id] !== null && $given[$question->id] !== ''
                ? (int) $given[$question->id]
                : null;

            $isCorrect = $selected !== null && $selected === $question->correctIndex();

            if ($isCorrect) {
                $score++;
            }

            $review[$question->id] = [
                'selected' => $selected,
                'correct' => $isCorrect,
            ];
        }

        $total = $questions->count();
        $percent = (int) round($score / $total * 100);

        $attempt = $quiz->attempts()->create([
            'user_id' => $user->id,
            'score' => $score,
            'total' => $total,
            'passed' => $percent >= $quiz->pass_mark,
            'answers' => $review,
            'completed_at' => now(),
        ]);

        return redirect()->route('quizzes.result', [$quiz, $attempt]);
    }

    private function enrolmentFor(int $userId, int $courseId): ?Enrolment
    {
        return Enrolment::query()
            ->where('course_id', $courseId)
            ->where('user_id', $userId)
            ->first();
    }
}
