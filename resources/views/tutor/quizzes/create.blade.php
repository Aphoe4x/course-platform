@extends('layouts.app', ['title' => 'New quiz'])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 780px;">
            <a class="breadcrumb" href="{{ route('tutor.courses.edit', $course) }}">← {{ $course->title }}</a>

            <span class="eyebrow">Teaching</span>
            <h1 style="margin-top: 10px;">Create a quiz</h1>
            <p class="muted" style="margin-top: 8px;">
                Add the title and pass mark now. Questions come next.
            </p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 22px;" role="alert">
                    Please fix the fields marked below.
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.quizzes.store', $course) }}" style="margin-top: 26px;">
                @csrf
                @include('tutor.quizzes._form', ['quiz' => null])

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save quiz</button>
                    <a class="btn" href="{{ route('tutor.courses.edit', $course) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
