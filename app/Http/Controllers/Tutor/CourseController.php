<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\CourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = $request->user()
            ->courses()
            ->withCount(['lessons', 'enrolments'])
            ->latest()
            ->paginate(10);

        return view('tutor.courses.index', [
            'courses' => $courses,
        ]);
    }

    public function create(): View
    {
        return view('tutor.courses.create');
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('cover_image');
        $data['user_id'] = $request->user()->id;
        $data['status'] = Course::STATUS_DRAFT;
        $data['price'] = 0;

        if ($file = $request->file('cover_image')) {
            $data['cover_image'] = $file->store('covers', 'public');
        }

        $course = Course::query()->create($data);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Course created. Add your first lesson when you are ready.');
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        $course->load([
            'lessons',
            'materials.lesson',
            'quizzes' => fn ($query) => $query->withCount('questions'),
        ]);

        return view('tutor.courses.edit', [
            'course' => $course,
        ]);
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $data = $request->safe()->except('cover_image');

        if ($file = $request->file('cover_image')) {
            if (filled($course->cover_image)) {
                Storage::disk('public')->delete($course->cover_image);
            }

            $data['cover_image'] = $file->store('covers', 'public');
        }

        $course->update($data);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Course details saved.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        $paths = $course->lessons()->pluck('video_path')
            ->merge($course->materials()->pluck('file_path'))
            ->push($course->cover_image)
            ->filter()
            ->all();

        $title = $course->title;
        $course->delete();

        Storage::disk('public')->delete($paths);

        return redirect()
            ->route('tutor.courses.index')
            ->with('status', '“'.$title.'” was deleted.');
    }

    public function publish(Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($course->lessons()->count() === 0) {
            return redirect()
                ->route('tutor.courses.edit', $course)
                ->withErrors(['publish' => 'Add at least one lesson before publishing this course.']);
        }

        $course->update(['status' => Course::STATUS_PUBLISHED]);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Course published. It is now visible in the catalogue.');
    }

    public function unpublish(Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $course->update(['status' => Course::STATUS_DRAFT]);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Course moved back to draft.');
    }
}
