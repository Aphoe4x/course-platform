<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\LessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function create(Course $course): View
    {
        $this->authorize('update', $course);

        return view('tutor.lessons.create', [
            'course' => $course,
            'nextPosition' => ((int) $course->lessons()->max('position')) + 1,
        ]);
    }

    public function store(LessonRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $data = $request->safe()->except(['video', 'remove_video']);
        $data['course_id'] = $course->id;
        $data['slug'] = Lesson::uniqueSlug($course->id, $data['title']);
        $data['position'] = $data['position'] ?? ((int) $course->lessons()->max('position')) + 1;
        $data['is_free'] = $request->boolean('is_free');

        if ($file = $request->file('video')) {
            $data['video_path'] = $file->store('videos/'.$course->id, 'public');
        }

        $course->lessons()->create($data);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Lesson added to '.$course->title.'.');
    }

    public function edit(Lesson $lesson): View
    {
        $this->authorize('update', $lesson->course);

        return view('tutor.lessons.edit', [
            'lesson' => $lesson,
            'course' => $lesson->course,
        ]);
    }

    public function update(LessonRequest $request, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $lesson->course);

        $data = $request->safe()->except(['video', 'remove_video']);
        $data['is_free'] = $request->boolean('is_free');

        if ($request->boolean('remove_video') && filled($lesson->video_path)) {
            Storage::disk('public')->delete($lesson->video_path);
            $data['video_path'] = null;
        }

        if ($file = $request->file('video')) {
            if (filled($lesson->video_path)) {
                Storage::disk('public')->delete($lesson->video_path);
            }

            $data['video_path'] = $file->store('videos/'.$lesson->course_id, 'public');
        }

        $lesson->update($data);

        return redirect()
            ->route('tutor.courses.edit', $lesson->course)
            ->with('status', 'Lesson saved.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $lesson->course);

        $course = $lesson->course;
        $title = $lesson->title;

        $paths = $lesson->materials()->pluck('file_path')
            ->push($lesson->video_path)
            ->filter()
            ->all();

        $lesson->delete();

        Storage::disk('public')->delete($paths);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', '“'.$title.'” was deleted.');
    }
}
