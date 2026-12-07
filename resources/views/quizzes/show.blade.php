@extends('layouts.app', ['title' => $quiz->title])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 900px;">
            <a class="breadcrumb" href="{{ route('courses.show', $course) }}">← {{ $course->title }}</a>

            <div class="spread" style="align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                <div>
                    <span class="eyebrow">Quiz</span>
                    <h1 style="margin-top: 10px;">{{ $quiz->title }}</h1>
                    @if (filled($quiz->description))
                        <p class="lead" style="margin-top: 12px;">{{ $quiz->description }}</p>
                    @endif
                </div>

                <div class="cluster" style="gap: 8px;">
                    <span class="badge">Pass mark {{ $quiz->pass_mark }}%</span>
                    @if ($bestPercent !== null)
                        <span class="badge badge-blue">Best {{ $bestPercent }}%</span>
                    @endif
                </div>
            </div>

            <div class="card card-pad" style="margin-top: 22px;">
                <div class="cluster" style="gap: 8px 22px;">
                    <span class="small muted">
                        {{ $quiz->questions->count() }} {{ Str::plural('question', $quiz->questions->count()) }}
                    </span>
                    <span class="small muted">Course: {{ $course->title }}</span>
                    @if ($quiz->lesson)
                        <span class="small muted">Lesson: {{ $quiz->lesson->title }}</span>
                    @endif
                    <span class="small muted">
                        {{ $attempts->count() }} {{ Str::plural('attempt', $attempts->count()) }}
                    </span>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 20px;" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if ($quiz->questions->isEmpty())
                <div class="card empty-state" style="margin-top: 24px;">
                    <h3>No questions yet</h3>
                    <p>
                        @if ($isOwner)
                            This quiz has no questions. Add them from the teaching workspace.
                        @else
                            The tutor has not added questions to this quiz yet. Check back soon.
                        @endif
                    </p>
                </div>
            @else
                <form method="POST" action="{{ route('quizzes.submit', $quiz) }}" style="margin-top: 24px;">
                    @csrf

                    <div class="stack">
                        @foreach ($quiz->questions as $question)
                            <fieldset class="card card-pad quiz-question">
                                <legend class="quiz-legend">Question {{ $loop->iteration }}</legend>
                                <p class="quiz-prompt">{{ $question->question }}</p>

                                <div class="option-list">
                                    @foreach ($question->optionList() as $index => $option)
                                        <label class="option-item">
                                            <input type="radio"
                                                   name="answers[{{ $question->id }}]"
                                                   value="{{ $index }}"
                                                   @checked(old('answers.'.$question->id) === (string) $index)
                                                   required>
                                            <span>{{ $option['text'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit">Submit answers</button>
                        <a class="btn" href="{{ route('courses.show', $course) }}">Back to course</a>
                    </div>
                </form>
            @endif

            @if ($attempts->isNotEmpty())
                <section class="section-block">
                    <h2>Your attempts</h2>
                    <div class="card">
                        <ul class="manage-list">
                            @foreach ($attempts as $attempt)
                                <li class="manage-row">
                                    <div class="manage-main">
                                        <div class="small" style="font-weight: 600;">
                                            {{ $attempt->percentage() }}% · {{ $attempt->score }} of {{ $attempt->total }} correct
                                        </div>
                                        <div class="tiny muted">
                                            {{ $attempt->completed_at?->diffForHumans() }}
                                        </div>
                                    </div>
                                    <span class="badge {{ $attempt->passed ? 'badge-green' : 'badge-amber' }}">
                                        {{ $attempt->passed ? 'Passed' : 'Not passed' }}
                                    </span>
                                    <a class="btn btn-sm" href="{{ route('quizzes.result', [$quiz, $attempt]) }}">Review</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
