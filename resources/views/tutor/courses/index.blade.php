@extends('layouts.app', ['title' => 'Your courses'])

@section('content')
    <div class="page">
        <div class="container">
            <div class="page-head">
                <div>
                    <span class="eyebrow">Teaching</span>
                    <h1 style="margin-top: 10px;">Your courses</h1>
                    <p class="muted" style="margin-top: 8px;">
                        Drafts stay private until you publish them. Published courses appear in the catalogue.
                    </p>
                </div>
                <a class="btn btn-primary" href="{{ route('tutor.courses.create') }}">New course</a>
            </div>

            @if ($courses->isEmpty())
                <div class="card empty-state">
                    <h3>No courses yet</h3>
                    <p>Create a course, add lessons and materials, then publish it when it is ready.</p>
                    <p style="margin-top: 18px;">
                        <a class="btn btn-primary" href="{{ route('tutor.courses.create') }}">Create your first course</a>
                    </p>
                </div>
            @else
                <div class="card">
                    <ul class="manage-list">
                        @foreach ($courses as $course)
                            <li class="manage-row">
                                <span class="manage-thumb" aria-hidden="true">
                                    @include('courses.partials.cover', ['course' => $course])
                                </span>

                                <div class="manage-main">
                                    <div class="cluster" style="gap: 8px;">
                                        <a href="{{ route('tutor.courses.edit', $course) }}" style="color: inherit; font-weight: 600;">
                                            {{ $course->title }}
                                        </a>
                                        @if ($course->isPublished())
                                            <span class="badge badge-green badge-dot">Published</span>
                                        @else
                                            <span class="badge badge-amber badge-dot">Draft</span>
                                        @endif
                                    </div>
                                    <div class="tiny muted" style="margin-top: 2px;">
                                        {{ $course->lessons_count }} {{ Str::plural('lesson', $course->lessons_count) }}
                                        · {{ $course->enrolments_count }} {{ Str::plural('student', $course->enrolments_count) }}
                                        · updated {{ $course->updated_at->diffForHumans() }}
                                    </div>
                                </div>

                                <div class="manage-actions">
                                    <a class="btn btn-sm" href="{{ route('courses.show', $course) }}">View</a>
                                    <a class="btn btn-sm" href="{{ route('tutor.courses.edit', $course) }}">Edit</a>

                                    @if ($course->isPublished())
                                        <form method="POST" action="{{ route('tutor.courses.unpublish', $course) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm" type="submit">Unpublish</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('tutor.courses.publish', $course) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-primary" type="submit">Publish</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('tutor.courses.destroy', $course) }}"
                                          onsubmit="return confirm('Delete “{{ $course->title }}” and all of its lessons? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @include('partials.pagination', ['paginator' => $courses])
            @endif
        </div>
    </div>
@endsection
