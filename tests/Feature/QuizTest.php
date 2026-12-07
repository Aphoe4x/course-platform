<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    private function enrol(User $student, Course $course): void
    {
        $course->enrolments()->create([
            'user_id' => $student->id,
            'enrolled_at' => now(),
        ]);
    }

    private function quizWithQuestions(Course $course): Quiz
    {
        $quiz = $course->quizzes()->create([
            'title' => 'Basics quiz',
            'description' => 'Two quick questions.',
            'pass_mark' => 60,
        ]);

        $quiz->questions()->create([
            'question' => 'Which tag holds the main content?',
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'options' => [
                ['text' => '<main>', 'correct' => true],
                ['text' => '<div>', 'correct' => false],
            ],
            'position' => 1,
        ]);

        $quiz->questions()->create([
            'question' => 'Every page needs an <h1>.',
            'type' => Question::TYPE_TRUE_FALSE,
            'options' => [
                ['text' => 'True', 'correct' => true],
                ['text' => 'False', 'correct' => false],
            ],
            'position' => 2,
        ]);

        return $quiz;
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);

        $this->get(route('quizzes.show', $quiz))->assertRedirect(route('login'));
    }

    public function test_students_must_be_enrolled_to_open_a_quiz(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('quizzes.show', $quiz))
            ->assertForbidden();
    }

    public function test_enrolled_students_see_the_questions(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)
            ->get(route('quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('Which tag holds the main content?')
            ->assertSee('Every page needs an &lt;h1&gt;.', false)
            ->assertSee('Pass mark 60%');
    }

    public function test_a_passing_attempt_is_graded_and_stored(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $questions = $quiz->questions()->get();

        $response = $this->actingAs($student)->post(route('quizzes.submit', $quiz), [
            'answers' => [
                $questions[0]->id => 0,
                $questions[1]->id => 0,
            ],
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();

        $response->assertRedirect(route('quizzes.result', [$quiz, $attempt]));

        $this->assertSame(2, $attempt->score);
        $this->assertSame(2, $attempt->total);
        $this->assertTrue($attempt->passed);
        $this->assertSame(100, $attempt->percentage());
        $this->assertNotNull($attempt->completed_at);
    }

    public function test_a_failing_attempt_is_marked_as_not_passed(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $questions = $quiz->questions()->get();

        $this->actingAs($student)->post(route('quizzes.submit', $quiz), [
            'answers' => [
                $questions[0]->id => 0,
                $questions[1]->id => 1,
            ],
        ])->assertRedirect();

        $attempt = QuizAttempt::query()->firstOrFail();

        $this->assertSame(1, $attempt->score);
        $this->assertFalse($attempt->passed);
    }

    public function test_the_result_page_shows_the_review_for_its_owner(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $attempt = $quiz->attempts()->create([
            'user_id' => $student->id,
            'score' => 1,
            'total' => 2,
            'passed' => false,
            'answers' => [],
            'completed_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('quizzes.result', [$quiz, $attempt]))
            ->assertOk()
            ->assertSee('Not quite yet.')
            ->assertSee('50%');
    }

    public function test_other_students_cannot_read_an_attempt(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create(['email' => 'one@example.com']);
        $other = User::factory()->create(['email' => 'two@example.com']);

        $attempt = $quiz->attempts()->create([
            'user_id' => $student->id,
            'score' => 1,
            'total' => 2,
            'passed' => false,
            'answers' => [],
            'completed_at' => now(),
        ]);

        $this->actingAs($other)
            ->get(route('quizzes.result', [$quiz, $attempt]))
            ->assertForbidden();

        $this->actingAs($course->tutor)
            ->get(route('quizzes.result', [$quiz, $attempt]))
            ->assertOk();
    }

    public function test_an_attempt_from_another_quiz_is_not_found(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $otherQuiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $attempt = $otherQuiz->attempts()->create([
            'user_id' => $student->id,
            'score' => 0,
            'total' => 0,
            'passed' => false,
            'answers' => [],
            'completed_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('quizzes.result', [$quiz, $attempt]))
            ->assertNotFound();
    }

    public function test_a_quiz_without_questions_cannot_be_taken(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = $course->quizzes()->create(['title' => 'Empty quiz', 'pass_mark' => 60]);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)
            ->from(route('quizzes.show', $quiz))
            ->post(route('quizzes.submit', $quiz))
            ->assertRedirect(route('quizzes.show', $quiz))
            ->assertSessionHasErrors('quiz');

        $this->assertDatabaseCount('quiz_attempts', 0);
    }

    public function test_a_tutor_can_create_a_quiz_with_a_question(): void
    {
        $tutor = User::factory()->create(['role' => User::ROLE_TUTOR]);
        $course = Course::factory()->create(['user_id' => $tutor->id]);
        $lesson = $course->lessons()->create(['title' => 'Intro', 'position' => 1]);

        $this->actingAs($tutor)
            ->post(route('tutor.quizzes.store', $course), [
                'title' => 'New quiz',
                'description' => 'Check the basics.',
                'pass_mark' => 70,
                'lesson_id' => $lesson->id,
            ])
            ->assertRedirect();

        $quiz = $course->quizzes()->firstOrFail();
        $this->assertSame(70, $quiz->pass_mark);
        $this->assertSame($lesson->id, $quiz->lesson_id);

        $this->actingAs($tutor)
            ->post(route('tutor.questions.store', $quiz), [
                'question' => 'Which tag is semantic?',
                'type' => Question::TYPE_MULTIPLE_CHOICE,
                'options' => ['<main>', '<div>', '', ''],
                'correct' => 0,
            ])
            ->assertRedirect(route('tutor.quizzes.edit', $quiz));

        $question = $quiz->questions()->firstOrFail();

        $this->assertCount(2, $question->optionList());
        $this->assertSame(0, $question->correctIndex());
    }

    public function test_true_false_questions_normalise_to_two_options(): void
    {
        $tutor = User::factory()->create(['role' => User::ROLE_TUTOR]);
        $course = Course::factory()->create(['user_id' => $tutor->id]);
        $quiz = $course->quizzes()->create(['title' => 'True false', 'pass_mark' => 50]);

        $this->actingAs($tutor)
            ->post(route('tutor.questions.store', $quiz), [
                'question' => 'A page should have one h1.',
                'type' => Question::TYPE_TRUE_FALSE,
                'options' => ['ignored', 'also ignored', '', ''],
                'correct' => 1,
            ])
            ->assertRedirect();

        $question = $quiz->questions()->firstOrFail();

        $this->assertSame(['True', 'False'], array_column($question->optionList(), 'text'));
        $this->assertSame(1, $question->correctIndex());
    }

    public function test_questions_need_at_least_two_options_and_a_valid_correct_choice(): void
    {
        $tutor = User::factory()->create(['role' => User::ROLE_TUTOR]);
        $course = Course::factory()->create(['user_id' => $tutor->id]);
        $quiz = $course->quizzes()->create(['title' => 'Validation', 'pass_mark' => 50]);

        $this->actingAs($tutor)
            ->from(route('tutor.questions.create', $quiz))
            ->post(route('tutor.questions.store', $quiz), [
                'question' => 'Only one option',
                'type' => Question::TYPE_MULTIPLE_CHOICE,
                'options' => ['One', '', '', ''],
                'correct' => 0,
            ])
            ->assertSessionHasErrors('options');

        $this->actingAs($tutor)
            ->from(route('tutor.questions.create', $quiz))
            ->post(route('tutor.questions.store', $quiz), [
                'question' => 'Correct points at a blank',
                'type' => Question::TYPE_MULTIPLE_CHOICE,
                'options' => ['One', 'Two', '', ''],
                'correct' => 3,
            ])
            ->assertSessionHasErrors('correct');

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_a_tutor_cannot_manage_another_tutors_quiz(): void
    {
        $tutor = User::factory()->create(['role' => User::ROLE_TUTOR]);
        $course = Course::factory()->published()->create();
        $quiz = $this->quizWithQuestions($course);
        $question = $quiz->questions()->firstOrFail();

        $this->actingAs($tutor)
            ->get(route('tutor.quizzes.edit', $quiz))
            ->assertForbidden();

        $this->actingAs($tutor)
            ->post(route('tutor.questions.store', $quiz), [
                'question' => 'Hijacked',
                'type' => Question::TYPE_MULTIPLE_CHOICE,
                'options' => ['A', 'B ', '', ''],
                'correct' => 0,
            ])
            ->assertForbidden();

        $this->actingAs($tutor)
            ->delete(route('tutor.questions.destroy', $question))
            ->assertForbidden();
    }

    public function test_enrolled_students_can_take_a_quiz_on_an_unpublished_course(): void
    {
        $course = Course::factory()->create(['status' => Course::STATUS_DRAFT]);
        $quiz = $this->quizWithQuestions($course);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)
            ->get(route('quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('Basics quiz');
    }
}
