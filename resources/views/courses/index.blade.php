@extends('layouts.app', ['title' => 'Courses'])

@section('content')
    <div class="page">
        <div class="container">
            <div class="page-head">
                <div>
                    <span class="eyebrow">Catalogue</span>
                    <h1 style="margin-top: 10px;">Courses you can finish.</h1>
                    <p class="muted" style="margin-top: 8px;">
                        {{ $courses->total() }} published {{ Str::plural('course', $courses->total()) }}, taught by working tutors.
                    </p>
                </div>

                <form class="search-bar" method="GET" action="{{ route('courses.index') }}" role="search">
                    <label class="sr-only" for="course-search" style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0);">Search courses</label>
                    <input id="course-search" class="input" type="search" name="q" value="{{ $search }}"
                           placeholder="Search by title" autocomplete="off">
                    <button class="btn btn-primary" type="submit">Search</button>
                </form>
            </div>

            @if ($search !== '')
                <p class="small muted" style="margin-bottom: 20px;">
                    Showing results for “{{ $search }}” · <a href="{{ route('courses.index') }}">Clear search</a>
                </p>
            @endif

            @if ($courses->isEmpty())
                <div class="card empty-state">
                    <h3>No courses found</h3>
                    <p>
                        @if ($search !== '')
                            Nothing matches “{{ $search }}”. Try a shorter search term.
                        @else
                            No courses have been published yet. Check back soon.
                        @endif
                    </p>
                    @if ($search !== '')
                        <p style="margin-top: 16px;"><a class="btn btn-sm" href="{{ route('courses.index') }}">Browse all courses</a></p>
                    @endif
                </div>
            @else
                <div class="course-grid">
                    @foreach ($courses as $course)
                        <a class="card card-hover course-card" href="{{ route('courses.show', $course) }}">
                            <div class="course-cover">
                                @include('courses.partials.cover', ['course' => $course])
                            </div>
                            <div class="course-card-body">
                                <div class="cluster" style="gap: 8px;">
                                    <span class="badge badge-blue">{{ ucfirst($course->level) }}</span>
                                    @if ($course->isFree())
                                        <span class="badge">Free</span>
                                    @endif
                                </div>
                                <h3 class="course-title">{{ $course->title }}</h3>
                                <p class="small muted">{{ Str::limit($course->summary, 110) }}</p>
                                <div class="course-card-foot">
                                    <span class="small muted truncate">{{ $course->tutor->name }}</span>
                                    <span class="small muted" style="white-space: nowrap;">
                                        {{ $course->lessons_count }} {{ Str::plural('lesson', $course->lessons_count) }}
                                    </span>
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
