@extends('layouts.app', ['title' => 'Add a lesson'])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 820px;">
            <a class="breadcrumb" href="{{ route('tutor.courses.edit', $course) }}">← {{ $course->title }}</a>

            <span class="eyebrow">Teaching</span>
            <h1 style="margin-top: 10px;">Add a lesson</h1>
            <p class="muted" style="margin-top: 8px;">
                Lesson {{ $nextPosition }} of {{ $course->title }}. You can upload the video now or add it later.
            </p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 22px;" role="alert">
                    Please fix the fields marked below.
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.lessons.store', $course) }}" enctype="multipart/form-data"
                  style="margin-top: 26px;">
                @csrf
                @include('tutor.lessons._form', ['lesson' => null, 'nextPosition' => $nextPosition])

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save lesson</button>
                    <a class="btn" href="{{ route('tutor.courses.edit', $course) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
