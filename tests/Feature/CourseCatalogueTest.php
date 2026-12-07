<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalogue_lists_only_published_courses(): void
    {
        Course::factory()->published()->create(['title' => 'Published Laravel Course']);
        Course::factory()->create(['title' => 'Hidden Draft Course']);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Published Laravel Course')
            ->assertDontSee('Hidden Draft Course');
    }

    public function test_the_catalogue_can_be_searched_by_title(): void
    {
        Course::factory()->published()->create(['title' => 'Laravel for Beginners']);
        Course::factory()->published()->create(['title' => 'Design Systems']);

        $this->get('/courses?q=Laravel')
            ->assertOk()
            ->assertSee('Laravel for Beginners')
            ->assertDontSee('Design Systems');
    }

    public function test_a_published_course_has_a_detail_page(): void
    {
        $course = Course::factory()->published()->create(['title' => 'Public Course']);
        Lesson::factory()->for($course)->create(['title' => 'First Lesson']);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Public Course')
            ->assertSee('First Lesson');
    }

    public function test_draft_courses_are_hidden_from_guests(): void
    {
        $course = Course::factory()->create();

        $this->get(route('courses.show', $course))->assertNotFound();
    }

    public function test_a_tutor_can_preview_their_own_draft(): void
    {
        $course = Course::factory()->create(['title' => 'My Draft']);

        $this->actingAs($course->tutor)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Draft preview');
    }

    public function test_a_guest_is_redirected_to_login_when_enrolling(): void
    {
        $course = Course::factory()->published()->create();

        $this->post(route('enrolments.store', $course))->assertRedirect(route('login'));

        $this->assertDatabaseCount('enrolments', 0);
    }

    public function test_a_student_can_enrol_only_once(): void
    {
        $course = Course::factory()->published()->create();
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post(route('enrolments.store', $course))
            ->assertRedirect(route('courses.show', $course));

        $this->actingAs($student)->post(route('enrolments.store', $course));

        $this->assertDatabaseCount('enrolments', 1);
        $this->assertDatabaseHas('enrolments', [
            'course_id' => $course->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_a_tutor_cannot_enrol_in_their_own_course(): void
    {
        $course = Course::factory()->published()->create();

        $this->actingAs($course->tutor)
            ->post(route('enrolments.store', $course))
            ->assertForbidden();

        $this->assertDatabaseCount('enrolments', 0);
    }

    public function test_a_student_can_leave_a_course(): void
    {
        $course = Course::factory()->published()->create();
        $student = User::factory()->create();

        $course->enrolments()->create([
            'user_id' => $student->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->delete(route('enrolments.destroy', $course))
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseCount('enrolments', 0);
    }
}
