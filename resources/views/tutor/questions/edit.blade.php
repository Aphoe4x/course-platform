@extends('layouts.app', ['title' => 'Edit question'])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 720px;">
            <a class="breadcrumb" href="{{ route('tutor.quizzes.edit', $quiz) }}">← {{ $quiz->title }}</a>

            <span class="eyebrow">Teaching</span>
            <h1 style="margin-top: 10px;">Edit question</h1>
            <p class="muted" style="margin-top: 8px;">{{ $quiz->title }}</p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 22px;" role="alert">
                    Please fix the fields marked below.
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.questions.update', $question) }}" style="margin-top: 26px;">
                @csrf
                @method('PUT')
                @include('tutor.questions._form', ['question' => $question])

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save question</button>
                    <a class="btn" href="{{ route('tutor.quizzes.edit', $quiz) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
