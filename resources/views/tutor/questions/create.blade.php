@extends('layouts.app', ['title' => 'Add a question'])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 720px;">
            <a class="breadcrumb" href="{{ route('tutor.quizzes.edit', $quiz) }}">← {{ $quiz->title }}</a>

            <span class="eyebrow">Teaching</span>
            <h1 style="margin-top: 10px;">Add a question</h1>
            <p class="muted" style="margin-top: 8px;">Question {{ $quiz->questions()->count() + 1 }} of {{ $quiz->title }}.</p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 22px;" role="alert">
                    Please fix the fields marked below.
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.questions.store', $quiz) }}" style="margin-top: 26px;">
                @csrf
                @include('tutor.questions._form', ['question' => null])

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save question</button>
                    <a class="btn" href="{{ route('tutor.quizzes.edit', $quiz) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
