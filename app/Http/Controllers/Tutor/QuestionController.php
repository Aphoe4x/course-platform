<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\QuestionRequest;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function create(Quiz $quiz): View
    {
        $this->authorize('update', $quiz->course);

        return view('tutor.questions.create', [
            'quiz' => $quiz,
            'question' => null,
        ]);
    }

    public function store(QuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz->course);

        $validated = $request->validated();

        $quiz->questions()->create([
            'question' => $validated['question'],
            'type' => $validated['type'],
            'options' => $this->normaliseOptions(
                $validated['type'],
                $validated['options'],
                (int) $validated['correct'],
            ),
            'position' => ((int) $quiz->questions()->max('position')) + 1,
        ]);

        return redirect()
            ->route('tutor.quizzes.edit', $quiz)
            ->with('status', 'Question added to '.$quiz->title.'.');
    }

    public function edit(Question $question): View
    {
        $this->authorize('update', $question->quiz->course);

        return view('tutor.questions.edit', [
            'quiz' => $question->quiz,
            'question' => $question,
        ]);
    }

    public function update(QuestionRequest $request, Question $question): RedirectResponse
    {
        $this->authorize('update', $question->quiz->course);

        $validated = $request->validated();

        $question->update([
            'question' => $validated['question'],
            'type' => $validated['type'],
            'options' => $this->normaliseOptions(
                $validated['type'],
                $validated['options'],
                (int) $validated['correct'],
            ),
        ]);

        return redirect()
            ->route('tutor.quizzes.edit', $question->quiz)
            ->with('status', 'Question saved.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $quiz = $question->quiz;

        $this->authorize('update', $quiz->course);

        $question->delete();

        return redirect()
            ->route('tutor.quizzes.edit', $quiz)
            ->with('status', 'Question removed.');
    }

    /**
     * Convert the submitted option fields into the stored option list.
     *
     * @param  array<int, string|null>  $options
     * @return list<array{text:string,correct:bool}>
     */
    private function normaliseOptions(string $type, array $options, int $correct): array
    {
        if ($type === Question::TYPE_TRUE_FALSE) {
            return [
                ['text' => 'True', 'correct' => $correct === 0],
                ['text' => 'False', 'correct' => $correct === 1],
            ];
        }

        $normalised = [];

        foreach ($options as $index => $text) {
            $text = trim((string) $text);

            if ($text === '') {
                continue;
            }

            $normalised[] = [
                'text' => $text,
                'correct' => $index === $correct,
            ];
        }

        return $normalised;
    }
}
