<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\MaterialRequest;
use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function store(MaterialRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validated();
        $lessonId = $validated['lesson_id'] ?? null;

        if ($lessonId !== null) {
            abort_unless(
                $course->lessons()->whereKey($lessonId)->exists(),
                422,
                'That lesson does not belong to this course.'
            );
        }

        $file = $request->file('file');
        $path = $file->store('materials/'.$course->id, 'public');

        $course->materials()->create([
            'lesson_id' => $lessonId,
            'title' => $validated['material_title'],
            'file_path' => $path,
            'file_type' => strtolower($file->getClientOriginalExtension()),
            'size' => $file->getSize(),
        ]);

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Study material uploaded.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $course = $material->course;

        $this->authorize('update', $course);

        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return redirect()
            ->route('tutor.courses.edit', $course)
            ->with('status', 'Study material removed.');
    }
}
