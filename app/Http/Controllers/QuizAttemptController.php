<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizAttemptController extends Controller
{
    public function show(Request $request, Quiz $quiz, QuizAttempt $attempt): View
    {
        abort_unless($attempt->quiz_id === $quiz->id, 404);

        $user = $request->user();
        $course = $quiz->course;

        $canView = $attempt->user_id === $user->id
            || $course->user_id === $user->id
            || $user->isAdmin();

        abort_unless($canView, 403);

        $quiz->load(['course.tutor', 'lesson', 'questions']);

        return view('quizzes.result', [
            'quiz' => $quiz,
            'course' => $course,
            'attempt' => $attempt,
        ]);
    }
}
