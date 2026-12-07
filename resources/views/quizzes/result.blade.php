@extends('layouts.app', ['title' => 'Quiz result'])

@section('content')
    @php
        $answers = $attempt->answers ?? [];
    @endphp

    <div class="page">
        <div class="container" style="max-width: 860px;">
            <a class="breadcrumb" href="{{ route('quizzes.show', $quiz) }}">← {{ $quiz->title }}</a>

            <div class="card card-pad" style="margin-top: 4px;">
                <div class="spread" style="align-items: flex-start; flex-wrap: wrap; gap: 18px;">
                    <div>
                        <span class="eyebrow">Result</span>
                        <h1 style="margin-top: 10px;">{{ $attempt->passed ? 'You passed.' : 'Not quite yet.' }}</h1>
                        <p class="muted" style="margin-top: 10px;">
                            {{ $attempt->score }} of {{ $attempt->total }} correct · pass mark {{ $quiz->pass_mark }}%
                        </p>
                    </div>

                    <div class="score-hero">
                        <strong>{{ $attempt->percentage() }}%</strong>
                        <span class="badge {{ $attempt->passed ? 'badge-green' : 'badge-amber' }}">
                            {{ $attempt->passed ? 'Passed' : 'Not passed' }}
                        </span>
                    </div>
                </div>

                <div class="progress-track" style="margin-top: 22px;">
                    <div class="progress-fill" style="width: {{ $attempt->percentage() }}%;"></div>
                </div>
            </div>

            <section class="section-block">
                <h2>Review your answers</h2>

                <div class="stack">
                    @foreach ($quiz->questions as $question)
                        @php
                            $selected = $answers[$question->id]['selected'] ?? null;
                            $options = $question->optionList();
                            $isCorrect = $selected !== null && $selected === $question->correctIndex();
                        @endphp

                        <div class="card card-pad">
                            <div class="spread" style="align-items: flex-start; gap: 14px;">
                                <div class="small" style="font-weight: 600;">{{ $loop->iteration }}. {{ $question->question }}</div>
                                <span class="badge {{ $isCorrect ? 'badge-green' : 'badge-amber' }}">
                                    {{ $isCorrect ? 'Correct' : 'Wrong' }}
                                </span>
                            </div>

                            <ul class="option-list" style="margin-top: 14px;">
                                @foreach ($options as $index => $option)
                                    @php
                                        $isAnswer = $index === $question->correctIndex();
                                        $isPicked = $index === $selected;
                                    @endphp
                                    <li class="option-item {{ $isAnswer ? 'is-correct' : ($isPicked ? 'is-wrong' : '') }}">
                                        <span class="option-marker">{{ $isAnswer ? '✓' : ($isPicked ? '✕' : '') }}</span>
                                        <span>{{ $option['text'] }}</span>
                                        @if ($isPicked)
                                            <span class="tiny muted" style="margin-left: auto;">Your answer</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            @if ($selected === null)
                                <p class="tiny muted" style="margin-top: 10px;">You left this question unanswered.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="form-actions">
                <a class="btn btn-primary" href="{{ route('quizzes.show', $quiz) }}">Try again</a>
                <a class="btn" href="{{ route('courses.show', $course) }}">Back to course</a>
            </div>
        </div>
    </div>
@endsection
