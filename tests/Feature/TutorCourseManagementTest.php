<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TutorCourseManagementTest extends TestCase
{
    use RefreshDatabase;

    private function tutor(): User
    {
        return User::factory()->create(['role' => User::ROLE_TUTOR]);
    }

    public function test_guests_are_redirected_from_the_tutor_workspace(): void
    {
        $this->get('/tutor/courses')->assertRedirect(route('login'));
    }

    public function test_students_cannot_enter_the_tutor_workspace(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student)->get('/tutor/courses')->assertForbidden();
    }

    public function test_tutors_only_see_their_own_courses(): void
    {
        $tutor = $this->tutor();
        Course::factory()->create(['user_id' => $tutor->id, 'title' => 'Mine to teach']);
        Course::factory()->create(['title' => 'Someone else course']);

        $this->actingAs($tutor)
            ->get('/tutor/courses')
            ->assertOk()
            ->assertSee('Mine to teach')
            ->assertDontSee('Someone else course');
    }

    public function test_a_tutor_can_create_a_draft_course(): void
    {
        Storage::fake('public');
        $tutor = $this->tutor();

        $response = $this->actingAs($tutor)->post('/tutor/courses', [
            'title' => 'New Course',
            'summary' => 'A short summary of the new course.',
            'description' => 'The longer description.',
            'level' => 'beginner',
            'cover_image' => UploadedFile::fake()->createWithContent(
                'cover.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII='),
            ),
        ]);

        $course = Course::query()->where('title', 'New Course')->firstOrFail();

        $response->assertRedirect(route('tutor.courses.edit', $course));
        $this->assertSame($tutor->id, $course->user_id);
        $this->assertSame(Course::STATUS_DRAFT, $course->status);
        $this->assertSame('0.00', $course->price);
        Storage::disk('public')->assertExists($course->cover_image);
    }

    public function test_a_tutor_can_update_their_own_course(): void
    {
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id, 'title' => 'Old title']);

        $this->actingAs($tutor)
            ->put(route('tutor.courses.update', $course), [
                'title' => 'New title',
                'summary' => 'Updated summary.',
                'description' => 'Updated description.',
                'level' => 'intermediate',
            ])
            ->assertRedirect(route('tutor.courses.edit', $course));

        $course->refresh();
        $this->assertSame('New title', $course->title);
        $this->assertSame('intermediate', $course->level);
    }

    public function test_a_tutor_cannot_edit_or_delete_another_tutors_course(): void
    {
        $tutor = $this->tutor();
        $other = Course::factory()->create();

        $this->actingAs($tutor)
            ->get(route('tutor.courses.edit', $other))
            ->assertForbidden();

        $this->actingAs($tutor)
            ->put(route('tutor.courses.update', $other), [
                'title' => 'Hijacked',
                'summary' => 'Nope.',
                'level' => 'beginner',
            ])
            ->assertForbidden();

        $this->actingAs($tutor)
            ->delete(route('tutor.courses.destroy', $other))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $other->id]);
    }

    public function test_a_course_needs_a_lesson_before_it_can_be_published(): void
    {
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);

        $this->actingAs($tutor)
            ->patch(route('tutor.courses.publish', $course))
            ->assertSessionHasErrors('publish');

        $this->assertSame(Course::STATUS_DRAFT, $course->fresh()->status);

        Lesson::factory()->for($course)->create();

        $this->actingAs($tutor)
            ->patch(route('tutor.courses.publish', $course))
            ->assertRedirect(route('tutor.courses.edit', $course));

        $this->assertSame(Course::STATUS_PUBLISHED, $course->fresh()->status);

        $this->actingAs($tutor)
            ->patch(route('tutor.courses.unpublish', $course))
            ->assertRedirect(route('tutor.courses.edit', $course));

        $this->assertSame(Course::STATUS_DRAFT, $course->fresh()->status);
    }

    public function test_a_tutor_can_add_a_lesson_with_a_video(): void
    {
        Storage::fake('public');
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);

        $this->actingAs($tutor)
            ->post(route('tutor.lessons.store', $course), [
                'title' => 'Intro to HTML',
                'summary' => 'Tags and structure.',
                'content' => 'Lesson notes.',
                'duration_minutes' => 12,
                'is_free' => '1',
                'video' => UploadedFile::fake()->create('lesson.mp4', 2048, 'video/mp4'),
            ])
            ->assertRedirect(route('tutor.courses.edit', $course));

        $lesson = $course->lessons()->firstOrFail();

        $this->assertSame('intro-to-html', $lesson->slug);
        $this->assertSame(1, $lesson->position);
        $this->assertTrue($lesson->is_free);
        $this->assertNotNull($lesson->video_path);
        Storage::disk('public')->assertExists($lesson->video_path);
    }

    public function test_lesson_slugs_stay_unique_inside_a_course(): void
    {
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);

        foreach (['Same title', 'Same title'] as $title) {
            $this->actingAs($tutor)->post(route('tutor.lessons.store', $course), [
                'title' => $title,
                'duration_minutes' => 5,
            ]);
        }

        $this->assertSame(
            ['same-title', 'same-title-2'],
            $course->lessons()->orderBy('id')->pluck('slug')->all()
        );
    }

    public function test_a_tutor_can_upload_a_study_material(): void
    {
        Storage::fake('public');
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);
        $lesson = Lesson::factory()->for($course)->create();

        $this->actingAs($tutor)
            ->post(route('tutor.materials.store', $course), [
                'material_title' => 'Project checklist',
                'lesson_id' => $lesson->id,
                'file' => UploadedFile::fake()->create('checklist.pdf', 500, 'application/pdf'),
            ])
            ->assertRedirect(route('tutor.courses.edit', $course));

        $material = $course->materials()->firstOrFail();

        $this->assertSame($lesson->id, $material->lesson_id);
        $this->assertSame('pdf', $material->file_type);
        Storage::disk('public')->assertExists($material->file_path);
    }

    public function test_materials_reject_executable_uploads(): void
    {
        Storage::fake('public');
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);

        $this->actingAs($tutor)
            ->post(route('tutor.materials.store', $course), [
                'material_title' => 'Bad file',
                'file' => UploadedFile::fake()->create('payload.exe', 10, 'application/x-msdownload'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('materials', 0);
    }

    public function test_a_material_can_only_be_attached_to_a_lesson_in_the_same_course(): void
    {
        Storage::fake('public');
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);
        $foreignLesson = Lesson::factory()->create();

        $this->actingAs($tutor)
            ->post(route('tutor.materials.store', $course), [
                'material_title' => 'Stray material',
                'lesson_id' => $foreignLesson->id,
                'file' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('materials', 0);
    }

    public function test_deleting_a_course_removes_its_files(): void
    {
        Storage::fake('public');
        $tutor = $this->tutor();
        $course = Course::factory()->create(['user_id' => $tutor->id]);

        Storage::disk('public')->put('covers/cover.jpg', 'image');
        Storage::disk('public')->put('videos/1/lesson.mp4', 'video');
        Storage::disk('public')->put('materials/1/guide.pdf', 'pdf');

        $course->update(['cover_image' => 'covers/cover.jpg']);
        $lesson = Lesson::factory()->for($course)->create(['video_path' => 'videos/1/lesson.mp4']);
        Material::query()->create([
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'title' => 'Guide',
            'file_path' => 'materials/1/guide.pdf',
            'file_type' => 'pdf',
            'size' => 3,
        ]);

        $this->actingAs($tutor)
            ->delete(route('tutor.courses.destroy', $course))
            ->assertRedirect(route('tutor.courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        Storage::disk('public')->assertMissing('covers/cover.jpg');
        Storage::disk('public')->assertMissing('videos/1/lesson.mp4');
        Storage::disk('public')->assertMissing('materials/1/guide.pdf');
    }

    public function test_material_downloads_are_limited_to_enrolled_students_and_the_tutor(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('materials/1/checklist.pdf', '%PDF-1.4');

        $course = Course::factory()->published()->create();
        $material = Material::query()->create([
            'course_id' => $course->id,
            'title' => 'Project checklist',
            'file_path' => 'materials/1/checklist.pdf',
            'file_type' => 'pdf',
            'size' => 8,
        ]);

        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('materials.download', $material))
            ->assertForbidden();

        $course->enrolments()->create([
            'user_id' => $student->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('materials.download', $material))
            ->assertOk()
            ->assertDownload('project-checklist.pdf');

        $this->actingAs($course->tutor)
            ->get(route('materials.download', $material))
            ->assertOk();
    }
}
