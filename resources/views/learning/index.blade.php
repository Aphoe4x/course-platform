@extends('layouts.app', ['title' => 'My learning'])

@section('content')
    <div class="page">
        <div class="container">
            <div class="page-head">
                <div>
                    <span class="eyebrow">Learning</span>
                    <h1 style="margin-top: 10px;">My learning</h1>
                    <p class="muted" style="margin-top: 8px;">
                        Every course you are enrolled in, with your progress through its lessons.
                    </p>
                </div>
                <a class="btn" href="{{ route('courses.index') }}">Browse courses</a>
            </div>

            @if ($courses->isEmpty())
                <div class="card empty-state">
                    <h3>You have not enrolled in a course yet</h3>
                    <p>Find a published course and enrol — it is free and takes one click.</p>
                    <p style="margin-top: 18px;">
                        <a class="btn btn-primary" href="{{ route('courses.index') }}">Browse the catalogue</a>
                    </p>
                </div>
            @else
                <div class="course-grid">
                    @foreach ($courses as $course)
                        @php
                            $percent = $course->lessons_count > 0
                                ? (int) round($course->completed_lessons_count / $course->lessons_count * 100)
                                : 0;
                        @endphp

                        <a class="card card-hover course-card" href="{{ route('courses.show', $course) }}">
                            <div class="course-cover">
                                @include('courses.partials.cover', ['course' => $course])
                            </div>
                            <div class="course-card-body">
                                <div class="cluster" style="gap: 8px;">
                                    @if ($course->isPublished())
                                        <span class="badge badge-blue">{{ ucfirst($course->level) }}</span>
                                    @else
                                        <span class="badge badge-amber">Unpublished</span>
                                    @endif
                                    @if ($percent === 100)
                                        <span class="badge badge-green badge-dot">Completed</span>
                                    @endif
                                </div>

                                <h3 class="course-title">{{ $course->title }}</h3>
                                <p class="small muted truncate">{{ $course->tutor->name }}</p>

                                <div style="margin-top: auto; padding-top: 14px;">
                                    <div class="progress-track">
                                        <div class="progress-fill" style="width: {{ $percent }}%;"></div>
                                    </div>
                                    <div class="progress-meta">
                                        <span>{{ $course->completed_lessons_count }} of {{ $course->lessons_count }} lessons</span>
                                        <span>{{ $percent }}%</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @include('partials.pagination', ['paginator' => $courses])
            @endif
        </div>
    </div>
@endsection
