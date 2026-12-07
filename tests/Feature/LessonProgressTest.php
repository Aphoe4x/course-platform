<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LessonProgressTest extends TestCase
{
    use RefreshDatabase;

    private function enrol(User $student, Course $course): void
    {
        $course->enrolments()->create([
            'user_id' => $student->id,
            'enrolled_at' => now(),
        ]);
    }

    public function test_guests_can_open_a_free_preview_lesson(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create([
            'title' => 'Open preview',
            'is_free' => true,
        ]);

        $this->get(route('lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee('Open preview')
            ->assertSee('Previewing a free lesson');
    }

    public function test_guests_are_blocked_from_a_locked_lesson(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create(['is_free' => false]);

        $this->get(route('lessons.show', [$course, $lesson]))->assertForbidden();
    }

    public function test_enrolled_students_can_open_a_locked_lesson(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create(['is_free' => false]);
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)
            ->get(route('lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee('Mark lesson complete');
    }

    public function test_a_lesson_from_another_course_is_not_found(): void
    {
        $course = Course::factory()->published()->create();
        $other = Lesson::factory()->create(['is_free' => true]);

        $this->get(route('lessons.show', [$course, $other]))->assertNotFound();
    }

    public function test_students_without_an_enrolment_cannot_track_progress(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post(route('lessons.complete', $lesson))
            ->assertForbidden();

        $this->assertDatabaseCount('lesson_progress', 0);
    }

    public function test_a_student_can_mark_a_lesson_complete_and_undo_it(): void
    {
        $course = Course::factory()->published()->create();
        $lesson = Lesson::factory()->for($course)->create();
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)
            ->from(route('lessons.show', [$course, $lesson]))
            ->post(route('lessons.complete', $lesson))
            ->assertRedirect(route('lessons.show', [$course, $lesson]));

        $this->assertDatabaseHas('lesson_progress', [
            'lesson_id' => $lesson->id,
            'user_id' => $student->id,
        ]);

        $this->actingAs($student)
            ->delete(route('lessons.incomplete', $lesson))
            ->assertRedirect();

        $this->assertDatabaseMissing('lesson_progress', [
            'lesson_id' => $lesson->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_completing_every_lesson_marks_the_enrolment_complete(): void
    {
        $course = Course::factory()->published()->create();
        $lessons = Lesson::factory()->for($course)->count(2)->sequence(
            ['position' => 1],
            ['position' => 2],
        )->create();
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)->post(route('lessons.complete', $lessons[0]));

        $enrolment = $course->enrolments()->where('user_id', $student->id)->firstOrFail();
        $this->assertNull($enrolment->completed_at);

        $this->actingAs($student)->post(route('lessons.complete', $lessons[1]));

        $this->assertNotNull($enrolment->fresh()->completed_at);

        $this->actingAs($student)->delete(route('lessons.incomplete', $lessons[1]));

        $this->assertNull($enrolment->fresh()->completed_at);
    }

    public function test_my_learning_lists_enrolled_courses_with_progress(): void
    {
        $student = User::factory()->create();

        $course = Course::factory()->published()->create(['title' => 'My enrolled course']);
        Lesson::factory()->for($course)->count(2)->sequence(
            ['position' => 1],
            ['position' => 2],
        )->create();

        Course::factory()->published()->create(['title' => 'Course I did not join']);

        $this->enrol($student, $course);

        $first = $course->lessons()->first();

        LessonProgress::query()->create([
            'lesson_id' => $first->id,
            'user_id' => $student->id,
            'completed_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('learning.index'))
            ->assertOk()
            ->assertSee('My enrolled course')
            ->assertDontSee('Course I did not join')
            ->assertSee('1 of 2 lessons');
    }

    public function test_enrolled_students_keep_access_to_an_unpublished_course(): void
    {
        $course = Course::factory()->create(['status' => Course::STATUS_DRAFT]);
        $lesson = Lesson::factory()->for($course)->create();
        $student = User::factory()->create();

        $this->enrol($student, $course);

        $this->actingAs($student)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee($course->title);

        $this->actingAs($student)
            ->get(route('lessons.show', [$course, $lesson]))
            ->assertOk();

        $this->get(route('courses.index'))->assertDontSee($course->title);
    }

    public function test_a_tutor_can_preview_their_own_locked_lesson(): void
    {
        $course = Course::factory()->create(['status' => Course::STATUS_DRAFT]);
        $lesson = Lesson::factory()->for($course)->create(['is_free' => false]);

        $this->actingAs($course->tutor)
            ->get(route('lessons.show', [$course, $lesson]))
            ->assertOk()
            ->assertSee('You are previewing your own course');
    }
}
