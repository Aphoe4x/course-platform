<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $courses = Course::query()
            ->whereHas('enrolments', fn ($query) => $query->where('user_id', $userId))
            ->with('tutor')
            ->withCount('lessons')
            ->withCount([
                'lessons as completed_lessons_count' => fn ($query) => $query->whereHas(
                    'progress',
                    fn ($progress) => $progress->where('user_id', $userId),
                ),
            ])
            ->latest()
            ->paginate(9);

        return view('learning.index', [
            'courses' => $courses,
        ]);
    }
}
