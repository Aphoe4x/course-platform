@extends('layouts.app', ['title' => $course->title])

@section('content')
    @php
        $durationLabel = \App\Models\Course::durationLabel($course->totalDurationMinutes());
        $materialCount = $course->materials->count();
        $quizCount = $course->quizzes->count();
        $completedCount = count($completedLessonIds);
        $lessonTotal = $course->lessons->count();
        $progressPercent = $enrolment && $lessonTotal > 0
            ? (int) round($completedCount / $lessonTotal * 100)
            : 0;
        $continueLesson = $nextLesson ?? $course->lessons->first();
    @endphp

    <div class="page">
        <div class="container">
            <a class="breadcrumb" href="{{ route('courses.index') }}">← All courses</a>

            @unless ($course->isPublished())
                <div class="alert alert-error" style="margin-bottom: 22px;">
                    <strong>Draft preview.</strong> This course is not published, so students cannot find or enrol in it.
                </div>
            @endunless

            <div class="course-layout">
                <div>
                    <div class="cluster" style="gap: 8px;">
                        <span class="badge badge-blue">{{ ucfirst($course->level) }}</span>
                        <span class="badge">{{ $course->isFree() ? 'Free' : 'Paid' }}</span>
                        @if ($enrolment)
                            <span class="badge badge-green">Enrolled</span>
                        @endif
                    </div>

                    <h1 style="margin-top: 16px;">{{ $course->title }}</h1>
                    <p class="lead" style="margin-top: 14px;">{{ $course->summary }}</p>

                    <div class="course-meta">
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 1 0-16 0"/><circle cx="12" cy="8" r="4"/></svg>
                            {{ $course->tutor->name }}
                        </span>
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5V6a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2Z"/><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H19"/></svg>
                            {{ $course->lessons->count() }} {{ Str::plural('lesson', $course->lessons->count()) }}
                        </span>
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            {{ $durationLabel }}
                        </span>
                        <span class="meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3 8-8"/><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg>
                            {{ $quizCount }} {{ Str::plural('quiz', $quizCount) }}
                        </span>
                    </div>

                    @if (filled($course->description))
                        <section class="section-block">
                            <h2>About this course</h2>
                            <div class="prose">
                                {!! nl2br(e($course->description)) !!}
                            </div>
                        </section>
                    @endif

                    <section class="section-block">
                        <h2>Curriculum</h2>

                        @if ($course->lessons->isEmpty())
                            <div class="card empty-state">
                                <h3>No lessons yet</h3>
                                <p>The tutor has not added any lessons to this course.</p>
                            </div>
                        @else
                            <ol class="curriculum">
                                @foreach ($course->lessons as $lesson)
                                    @php
                                        $isComplete = in_array($lesson->id, $completedLessonIds, true);
                                        $canOpen = $lesson->is_free || $enrolment || $isOwner;
                                    @endphp
                                    <li class="curriculum-item">
                                        @if ($canOpen)
                                            <a class="curriculum-link" href="{{ route('lessons.show', [$course, $lesson]) }}">
                                                <span class="lesson-number {{ $isComplete ? 'is-complete' : ($lesson->is_free ? 'is-free' : '') }}">
                                                    {{ $isComplete ? '✓' : $loop->iteration }}
                                                </span>
                                                <div style="min-width: 0;">
                                                    <div class="small lesson-title" style="font-weight: 600;">{{ $lesson->title }}</div>
                                                    <div class="tiny muted">
                                                        {{ $lesson->duration_minutes ? $lesson->duration_minutes.' min' : 'Lesson' }}
                                                        @if (filled($lesson->summary)) · {{ Str::limit($lesson->summary, 70) }} @endif
                                                    </div>
                                                </div>
                                                @if ($isComplete)
                                                    <span class="badge badge-green">Completed</span>
                                                @elseif ($lesson->is_free)
                                                    <span class="badge badge-blue">Free preview</span>
                                                @else
                                                    <span class="badge badge-green">Unlocked</span>
                                                @endif
                                            </a>
                                        @else
                                            <span class="lesson-number">{{ $loop->iteration }}</span>
                                            <div style="min-width: 0; flex: 1;">
                                                <div class="small" style="font-weight: 600;">{{ $lesson->title }}</div>
                                                <div class="tiny muted">
                                                    {{ $lesson->duration_minutes ? $lesson->duration_minutes.' min' : 'Lesson' }}
                                                    @if (filled($lesson->summary)) · {{ Str::limit($lesson->summary, 70) }} @endif
                                                </div>
                                            </div>
                                            <span class="badge">Enrolled only</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </section>

                    @if ($materialCount > 0)
                        <section class="section-block">
                            <h2>Study materials</h2>
                            <div class="card card-pad">
                                <ul class="resource-list">
                                    @foreach ($course->materials as $material)
                                        <li class="resource-item">
                                            <span class="resource-icon">{{ $material->extension() ?: 'file' }}</span>
                                            <div style="min-width: 0;">
                                                <div class="small" style="font-weight: 600;">{{ $material->title }}</div>
                                                <div class="tiny muted">
                                                    {{ strtoupper($material->extension() ?: 'FILE') }}
                                                    · {{ $material->humanSize() }}
                                                    @if ($material->lesson) · {{ $material->lesson->title }} @endif
                                                </div>
                                            </div>
                                            @if (($enrolment || $isOwner) && Route::has('materials.download'))
                                                <a class="btn btn-sm" href="{{ route('materials.download', $material) }}">Download</a>
                                            @elseif (! $enrolment && ! $isOwner)
                                                <span class="badge">Enrol to download</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </section>
                    @endif

                    @if ($quizCount > 0)
                        <section class="section-block">
                            <h2>Quizzes</h2>
                            <div class="stack">
                                @foreach ($course->quizzes as $quiz)
                                    <div class="card card-pad spread">
                                        <div>
                                            <div class="small" style="font-weight: 600;">{{ $quiz->title }}</div>
                                            <div class="tiny muted">
                                                {{ $quiz->questions_count }} {{ Str::plural('question', $quiz->questions_count) }}
                                                · pass mark {{ $quiz->pass_mark }}%
                                                @if ($quiz->lesson) · {{ $quiz->lesson->title }} @endif
                                            </div>
                                        </div>
                                        @if (($enrolment || $isOwner) && Route::has('quizzes.show'))
                                            <a class="btn btn-sm" href="{{ route('quizzes.show', $quiz) }}">Open quiz</a>
                                        @elseif (! $enrolment && ! $isOwner)
                                            <span class="badge">Enrol to take</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <aside>
                    <div class="card buy-card">
                        <div class="buy-cover">
                            @include('courses.partials.cover', ['course' => $course])
                        </div>
                        <div class="card-body">
                            <div class="spread">
                                <strong style="font-size: 1.35rem;">{{ $course->isFree() ? 'Free' : '₦'.number_format((float) $course->price) }}</strong>
                                @if ($enrolment)
                                    <span class="badge badge-green badge-dot">Enrolled</span>
                                @endif
                            </div>

                            <div style="margin-top: 18px;">
                                @auth
                                    @if ($isOwner)
                                        <p class="small muted" style="margin-bottom: 12px;">You teach this course.</p>
                                        @if (Route::has('tutor.courses.edit'))
                                            <a class="btn btn-primary btn-block" href="{{ route('tutor.courses.edit', $course) }}">Manage course</a>
                                        @endif
                                    @elseif ($enrolment)
                                        @if ($continueLesson)
                                            <a class="btn btn-primary btn-block" href="{{ route('lessons.show', [$course, $continueLesson]) }}">
                                                {{ $completedCount > 0 ? 'Continue learning' : 'Start learning' }}
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('enrolments.destroy', $course) }}" style="margin-top: 10px;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-block" type="submit">Leave course</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('enrolments.store', $course) }}">
                                            @csrf
                                            <button class="btn btn-primary btn-block btn-lg" type="submit">Enrol for free</button>
                                        </form>
                                        <p class="tiny muted text-center" style="margin-top: 10px;">No payment needed.</p>
                                    @endif
                                @else
                                    <a class="btn btn-primary btn-block btn-lg" href="{{ route('login') }}">Log in to enrol</a>
                                    <p class="tiny muted text-center" style="margin-top: 10px;">
                                        New here? <a href="{{ route('register') }}">Create a free account</a>.
                                    </p>
                                @endauth
                            </div>

                            @if ($enrolment && $lessonTotal > 0)
                                <div style="margin-top: 18px;">
                                    <div class="progress-meta" style="margin-top: 0;">
                                        <span>Your progress</span>
                                        <span style="font-weight: 600; color: var(--text);">{{ $progressPercent }}%</span>
                                    </div>
                                    <div class="progress-track" style="margin-top: 6px;">
                                        <div class="progress-fill" style="width: {{ $progressPercent }}%;"></div>
                                    </div>
                                    <div class="progress-meta">
                                        <span>{{ $completedCount }} of {{ $lessonTotal }} lessons</span>
                                        @if ($progressPercent === 100)
                                            <span style="color: var(--success); font-weight: 600;">Course complete</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <ul class="buy-list">
                                <li><span>Lessons</span><strong>{{ $course->lessons->count() }}</strong></li>
                                <li><span>Study materials</span><strong>{{ $materialCount }}</strong></li>
                                <li><span>Quizzes</span><strong>{{ $quizCount }}</strong></li>
                                <li><span>Level</span><strong>{{ ucfirst($course->level) }}</strong></li>
                                <li><span>Access</span><strong>Self-paced</strong></li>
                            </ul>
                        </div>
                    </div>

                    <section class="section-block">
                        <h2>Your tutor</h2>
                        <div class="card card-pad">
                            <div class="tutor-line">
                                <span class="avatar" aria-hidden="true">{{ Str::of($course->tutor->name)->substr(0, 1) }}</span>
                                <div>
                                    <div class="small" style="font-weight: 600;">{{ $course->tutor->name }}</div>
                                    <div class="tiny muted">
                                        {{ $publishedCount }} published {{ Str::plural('course', $publishedCount) }}
                                    </div>
                                </div>
                            </div>
                            @if (filled($course->tutor->bio))
                                <p class="small muted" style="margin-top: 14px;">{{ $course->tutor->bio }}</p>
                            @endif
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
@endsection
