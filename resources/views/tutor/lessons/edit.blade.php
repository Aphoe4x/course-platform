@extends('layouts.app', ['title' => 'Edit '.$lesson->title])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 820px;">
            <a class="breadcrumb" href="{{ route('tutor.courses.edit', $course) }}">← {{ $course->title }}</a>

            <span class="eyebrow">Teaching</span>
            <h1 style="margin-top: 10px;">Edit lesson</h1>
            <p class="muted" style="margin-top: 8px;">{{ $course->title }} · position {{ $lesson->position }}</p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 22px;" role="alert">
                    Please fix the fields marked below.
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.lessons.update', $lesson) }}" enctype="multipart/form-data"
                  style="margin-top: 26px;">
                @csrf
                @method('PUT')
                @include('tutor.lessons._form', ['lesson' => $lesson])

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save lesson</button>
                    <a class="btn" href="{{ route('tutor.courses.edit', $course) }}">Cancel</a>
                </div>
            </form>

            <div class="card danger-zone" style="margin-top: 32px;">
                <div class="card-head">
                    <h2 style="font-size: 1.05rem;">Delete this lesson</h2>
                </div>
                <div class="card-body spread" style="flex-wrap: wrap;">
                    <p class="small muted">This also removes its video and any study materials attached to it.</p>
                    <form method="POST" action="{{ route('tutor.lessons.destroy', $lesson) }}"
                          onsubmit="return confirm('Delete the lesson “{{ $lesson->title }}”?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete lesson</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
