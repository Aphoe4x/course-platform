@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Courses that end with something built</span>
                <h1 style="margin-top: 14px;">Learn from tutors who still do the work.</h1>
                <p class="lead" style="margin-top: 18px;">
                    Watch short lessons, download the study materials, then prove it with a quiz.
                    Every course is built around a real project you can finish — not just watch.
                </p>
                <div class="hero-actions">
                    @auth
                        <a class="btn btn-primary btn-lg" href="{{ route('courses.index') }}">Browse courses</a>
                        @if (Route::has('learning.index'))
                            <a class="btn btn-lg" href="{{ route('learning.index') }}">My learning</a>
                        @endif
                    @else
                        <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Start learning free</a>
                        <a class="btn btn-lg" href="{{ route('courses.index') }}">Browse courses</a>
                    @endauth
                </div>
                <p class="hero-note">No card required. Create a free account and enrol in a published course.</p>
            </div>

            <div class="hero-panel" aria-hidden="true">
                <div class="hero-panel-head">
                    <span class="window-dot"></span>
                    <span class="window-dot"></span>
                    <span class="window-dot"></span>
                    <span class="tiny muted" style="margin-left: 8px;">My learning</span>
                </div>
                <div class="hero-panel-body">
                    <div class="spread" style="margin-bottom: 14px;">
                        <strong style="font-size: 0.95rem;">Practical Web Development</strong>
                        <span class="badge badge-blue badge-dot">In progress</span>
                    </div>
                    <div class="mini-bar" style="margin-bottom: 18px;"><span style="width: 50%;"></span></div>

                    <div class="mini-row">
                        <span class="mini-thumb">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 8 6 4-6 4V8Z"/><rect x="3" y="4" width="18" height="16" rx="2"/></svg>
                        </span>
                        <div style="flex: 1; min-width: 0;">
                            <div class="small" style="font-weight: 600;">1. HTML foundations</div>
                            <div class="tiny muted">Video · 18 min · completed</div>
                        </div>
                        <span class="badge badge-green">Done</span>
                    </div>

                    <div class="mini-row">
                        <span class="mini-thumb">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 8 6 4-6 4V8Z"/><rect x="3" y="4" width="18" height="16" rx="2"/></svg>
                        </span>
                        <div style="flex: 1; min-width: 0;">
                            <div class="small" style="font-weight: 600;">2. Styling with CSS</div>
                            <div class="tiny muted">Video · 24 min</div>
                        </div>
                        <span class="badge">Next</span>
                    </div>

                    <div class="mini-row">
                        <span class="mini-thumb">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3 8-8"/><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg>
                        </span>
                        <div style="flex: 1; min-width: 0;">
                            <div class="small" style="font-weight: 600;">HTML foundations quiz</div>
                            <div class="tiny muted">3 questions · pass mark 60%</div>
                        </div>
                        <span class="badge badge-amber">To do</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 8px;">
        <div class="container">
            <div class="grid grid-3">
                <article class="card feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 8 6 4-6 4V8Z"/><rect x="3" y="4" width="18" height="16" rx="2"/></svg>
                    </span>
                    <h3>Video lessons</h3>
                    <p>Tutors upload lessons in order, with an optional video and written notes so you can follow along at your own pace.</p>
                </article>

                <article class="card feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3v5h5"/><path d="M19 8v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5Z"/><path d="M9 13h6M9 17h4"/></svg>
                    </span>
                    <h3>Study materials</h3>
                    <p>Checklists, slides and worksheets live beside the lesson, ready to download once you are enrolled.</p>
                </article>

                <article class="card feature">
                    <span class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3 8-8"/><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg>
                    </span>
                    <h3>Quizzes that mark themselves</h3>
                    <p>Multiple-choice and true/false questions are graded on submit, with a pass mark set by the tutor.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div class="card card-pad" style="padding: 40px;">
                <div class="spread" style="align-items: flex-start; flex-wrap: wrap;">
                    <div style="max-width: 52ch;">
                        <span class="eyebrow">For tutors</span>
                        <h2 style="margin-top: 10px;">Publish a course without wrestling with tooling.</h2>
                        <p class="muted" style="margin-top: 12px;">
                            Create a course, add lessons, upload a video and study materials, build a quiz, then publish.
                            You keep control of the draft until you are ready.
                        </p>
                    </div>
                    <a class="btn btn-primary" href="{{ route('register', ['role' => 'tutor']) }}">Create a tutor account</a>
                </div>
            </div>
        </div>
    </section>
@endsection
