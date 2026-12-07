@extends('layouts.app', ['title' => 'Edit '.$quiz->title])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 820px;">
            <a class="breadcrumb" href="{{ route('tutor.courses.edit', $course) }}">← {{ $course->title }}</a>

            <div class="page-head" style="margin-bottom: 20px;">
                <div>
                    <span class="eyebrow">Teaching</span>
                    <h1 style="margin-top: 10px;">{{ $quiz->title }}</h1>
                    <p class="muted" style="margin-top: 8px;">
                        {{ $quiz->questions->count() }} {{ Str::plural('question', $quiz->questions->count()) }}
                        · pass mark {{ $quiz->pass_mark }}%
                    </p>
                </div>
                <a class="btn" href="{{ route('quizzes.show', $quiz) }}">Preview quiz</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-bottom: 20px;" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card">
                <div class="card-head">
                    <h2 style="font-size: 1.05rem;">Quiz details</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tutor.quizzes.update', $quiz) }}">
                        @csrf
                        @method('PUT')
                        @include('tutor.quizzes._form', ['quiz' => $quiz])

                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">Save details</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card" style="margin-top: 20px;">
                <div class="card-head" style="align-items: center;">
                    <div>
                        <h2 style="font-size: 1.05rem;">Questions</h2>
                        <p class="tiny muted" style="margin-top: 2px;">Students see them in this order.</p>
                    </div>
                    <a class="btn btn-sm btn-primary" href="{{ route('tutor.questions.create', $quiz) }}">Add question</a>
                </div>

                @if ($quiz->questions->isEmpty())
                    <div class="empty-state">
                        <h3>No questions yet</h3>
                        <p>Add a question so this quiz can be taken.</p>
                        <p style="margin-top: 16px;">
                            <a class="btn btn-primary btn-sm" href="{{ route('tutor.questions.create', $quiz) }}">Add the first question</a>
                        </p>
                    </div>
                @else
                    <ul class="manage-list">
                        @foreach ($quiz->questions as $question)
                            <li class="manage-row" style="align-items: flex-start;">
                                <span class="lesson-number">{{ $loop->iteration }}</span>
                                <div class="manage-main">
                                    <div class="small" style="font-weight: 600;">{{ $question->question }}</div>
                                    <div class="tiny muted" style="margin-top: 4px;">
                                        {{ $question->type === \App\Models\Question::TYPE_TRUE_FALSE ? 'True / false' : 'Multiple choice' }}
                                        · {{ count($question->optionList()) }} options
                                        · answer: {{ $question->optionList()[$question->correctIndex() ?? 0]['text'] ?? '—' }}
                                    </div>
                                </div>
                                <div class="manage-actions">
                                    <a class="btn btn-sm" href="{{ route('tutor.questions.edit', $question) }}">Edit</a>
                                    <form method="POST" action="{{ route('tutor.questions.destroy', $question) }}"
                                          onsubmit="return confirm('Remove this question?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="card danger-zone" style="margin-top: 20px;">
                <div class="card-head">
                    <h2 style="font-size: 1.05rem;">Delete this quiz</h2>
                </div>
                <div class="card-body spread" style="flex-wrap: wrap;">
                    <p class="small muted" style="max-width: 48ch;">
                        Deleting removes the quiz, its questions and every student attempt.
                    </p>
                    <form method="POST" action="{{ route('tutor.quizzes.destroy', $quiz) }}"
                          onsubmit="return confirm('Delete “{{ $quiz->title }}” and all of its questions?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete quiz</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
