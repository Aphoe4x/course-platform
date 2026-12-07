@extends('layouts.app', ['title' => $lesson->title])

@section('content')
    @php
        $position = $lessons->pluck('id')->search($lesson->id);
        $position = $position === false ? 1 : $position + 1;
        $isComplete = in_array($lesson->id, $completedLessonIds, true);
        $canTrack = $enrolment !== null;
        $canOpen = fn ($item) => $item->is_free || $enrolment !== null || $isOwner;
        $completedCount = count($completedLessonIds);
        $totalLessons = $lessons->count();
        $percent = $totalLessons > 0 ? (int) round($completedCount / $totalLessons * 100) : 0;
    @endphp

    <div class="page">
        <div class="container">
            <div class="spread" style="margin-bottom: 20px; flex-wrap: wrap;">
                <a class="breadcrumb" style="margin-bottom: 0;" href="{{ route('courses.show', $course) }}">← {{ $course->title }}</a>
                <span class="badge">Lesson {{ $position }} of {{ $totalLessons }}</span>
            </div>

            <div class="lesson-layout">
                <div>
                    <div class="video-frame">
                        @if ($lesson->hasVideo())
                            <video controls preload="metadata" playsinline
                                   src="{{ Storage::disk('public')->url($lesson->video_path) }}"></video>
                        @else
                            <div class="video-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m10 9 5 3-5 3V9Z"/>
                                </svg>
                                No video for this lesson — the notes are below.
                            </div>
                        @endif
                    </div>

                    <div class="cluster" style="gap: 8px; margin-top: 22px;">
                        @if ($lesson->is_free)
                            <span class="badge badge-blue">Free preview</span>
                        @endif
                        @if ($isComplete)
                            <span class="badge badge-green badge-dot">Completed</span>
                        @endif
                        @unless ($enrolment || $isOwner)
                            <span class="badge">Preview mode</span>
                        @endunless
                    </div>

                    <h1 class="lesson-title">{{ $lesson->title }}</h1>

                    @if (filled($lesson->summary))
                        <p class="lead" style="margin-top: 12px;">{{ $lesson->summary }}</p>
                    @endif

                    <div class="course-meta">
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            {{ $lesson->duration_minutes ? $lesson->duration_minutes.' min' : 'Self-paced' }}
                        </span>
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5V6a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2Z"/><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H19"/></svg>
                            {{ $course->title }}
                        </span>
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 1 0-16 0"/><circle cx="12" cy="8" r="4"/></svg>
                            {{ $course->tutor->name }}
                        </span>
                    </div>

                    @if (filled($lesson->content))
                        <div class="card card-pad" style="margin-top: 26px;">
                            <div class="prose">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>
                        </div>
                    @endif

                    @if ($lesson->materials->isNotEmpty())
                        <section class="section-block">
                            <h2>Lesson materials</h2>
                            <div class="card card-pad">
                                <ul class="resource-list">
                                    @foreach ($lesson->materials as $material)
                                        <li class="resource-item">
                                            <span class="resource-icon">{{ $material->extension() ?: 'file' }}</span>
                                            <div style="min-width: 0;">
                                                <div class="small" style="font-weight: 600;">{{ $material->title }}</div>
                                                <div class="tiny muted">{{ strtoupper($material->extension() ?: 'FILE') }} · {{ $material->humanSize() }}</div>
                                            </div>
                                            @if (($enrolment || $isOwner))
                                                <a class="btn btn-sm" href="{{ route('materials.download', $material) }}">Download</a>
                                            @else
                                                <span class="badge">Enrol to download</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </section>
                    @endif

                    @if ($lessonQuizzes->isNotEmpty())
                        <section class="section-block">
                            <h2>Lesson quiz</h2>
                            <div class="stack">
                                @foreach ($lessonQuizzes as $quiz)
                                    <div class="card card-pad spread">
                                        <div>
                                            <div class="small" style="font-weight: 600;">{{ $quiz->title }}</div>
                                            <div class="tiny muted">
                                                {{ $quiz->questions_count }} {{ Str::plural('question', $quiz->questions_count) }}
                                                · pass mark {{ $quiz->pass_mark }}%
                                            </div>
                                        </div>
                                        @if ($enrolment || $isOwner)
                                            @if (Route::has('quizzes.show'))
                                                <a class="btn btn-sm" href="{{ route('quizzes.show', $quiz) }}">Open quiz</a>
                                            @else
                                                <span class="badge">Quiz module next</span>
                                            @endif
                                        @else
                                            <span class="badge">Enrol to take</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <div class="card card-pad" style="margin-top: 32px;">
                        @if ($canTrack)
                            <div class="spread" style="flex-wrap: wrap;">
                                <div>
                                    <div class="small" style="font-weight: 600;">
                                        {{ $isComplete ? 'You finished this lesson' : 'Finished this lesson?' }}
                                    </div>
                                    <div class="tiny muted">
                                        {{ $isComplete ? 'Your progress is saved on this account.' : 'Mark it complete to update your course progress.' }}
                                    </div>
                                </div>

                                @if ($isComplete)
                                    <form method="POST" action="{{ route('lessons.incomplete', $lesson) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm" type="submit">Mark as not complete</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('lessons.complete', $lesson) }}">
                                        @csrf
                                        <button class="btn btn-primary" type="submit">Mark lesson complete</button>
                                    </form>
                                @endif
                            </div>
                        @elseif ($isOwner)
                            <div class="small muted">You are previewing your own course. Students see progress controls here.</div>
                        @else
                            <div class="spread" style="flex-wrap: wrap;">
                                <div>
                                    <div class="small" style="font-weight: 600;">Previewing a free lesson</div>
                                    <div class="tiny muted">Enrol to track progress and unlock the rest of the course.</div>
                                </div>
                                <a class="btn btn-primary btn-sm" href="{{ route('courses.show', $course) }}">Enrol for free</a>
                            </div>
                        @endif
                    </div>

                    <div class="spread" style="margin-top: 24px; flex-wrap: wrap;">
                        @if ($previousLesson && $canOpen($previousLesson))
                            <a class="btn" href="{{ route('lessons.show', [$course, $previousLesson]) }}">← Previous lesson</a>
                        @else
                            <span></span>
                        @endif

                        @if ($nextLesson && $canOpen($nextLesson))
                            <a class="btn btn-primary" href="{{ route('lessons.show', [$course, $nextLesson]) }}">Next lesson →</a>
                        @elseif ($nextLesson)
                            <a class="btn" href="{{ route('courses.show', $course) }}">Enrol to continue →</a>
                        @endif
                    </div>
                </div>

                <aside>
                    @if ($enrolment)
                        <div class="card card-pad" style="margin-bottom: 20px;">
                            <div class="spread">
                                <span class="small" style="font-weight: 600;">Your progress</span>
                                <span class="badge badge-blue">{{ $percent }}%</span>
                            </div>
                            <div class="progress-track" style="margin-top: 12px;">
                                <div class="progress-fill" style="width: {{ $percent }}%;"></div>
                            </div>
                            <div class="progress-meta">
                                <span>{{ $completedCount }} of {{ $totalLessons }} lessons</span>
                                @if ($percent === 100)
                                    <span style="color: var(--success); font-weight: 600;">Course complete</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-head">
                            <h2 style="font-size: 1rem;">Course content</h2>
                        </div>
                        <ul class="lesson-side-list">
                            @foreach ($lessons as $item)
                                @php
                                    $itemDone = in_array($item->id, $completedLessonIds, true);
                                    $itemOpen = $canOpen($item);
                                @endphp
                                <li class="lesson-side-item {{ $item->id === $lesson->id ? 'is-active' : '' }} {{ $itemDone ? 'is-complete' : '' }}">
                                    @if ($itemOpen)
                                        <a href="{{ route('lessons.show', [$course, $item]) }}">
                                            <span class="lesson-number {{ $itemDone ? 'is-complete' : '' }}">{{ $itemDone ? '✓' : $loop->iteration }}</span>
                                            <span class="truncate">{{ $item->title }}</span>
                                        </a>
                                    @else
                                        <span class="lesson-number">{{ $loop->iteration }}</span>
                                        <span class="truncate" style="flex: 1; color: var(--text-muted);">{{ $item->title }}</span>
                                        <span class="badge">Locked</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
