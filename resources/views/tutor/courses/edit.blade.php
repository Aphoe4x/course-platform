@extends('layouts.app', ['title' => 'Edit '.$course->title])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 880px;">
            <a class="breadcrumb" href="{{ route('tutor.courses.index') }}">← Your courses</a>

            <div class="page-head" style="margin-bottom: 20px;">
                <div>
                    <div class="cluster" style="gap: 8px;">
                        <span class="eyebrow">Teaching</span>
                        @if ($course->isPublished())
                            <span class="badge badge-green badge-dot">Published</span>
                        @else
                            <span class="badge badge-amber badge-dot">Draft</span>
                        @endif
                    </div>
                    <h1 style="margin-top: 10px;">{{ $course->title }}</h1>
                </div>

                <div class="cluster">
                    <a class="btn" href="{{ route('courses.show', $course) }}">View course</a>

                    @if ($course->isPublished())
                        <form method="POST" action="{{ route('tutor.courses.unpublish', $course) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn" type="submit">Unpublish</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('tutor.courses.publish', $course) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-primary" type="submit">Publish course</button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-bottom: 20px;" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="stat-strip" style="margin-bottom: 20px;">
                <div class="stat">
                    <strong>{{ $course->lessons->count() }}</strong>
                    <span>{{ Str::plural('Lesson', $course->lessons->count()) }}</span>
                </div>
                <div class="stat">
                    <strong>{{ $course->enrolments()->count() }}</strong>
                    <span>{{ Str::plural('Student', $course->enrolments()->count()) }}</span>
                </div>
                <div class="stat">
                    <strong>{{ $course->materials->count() }}</strong>
                    <span>{{ Str::plural('Material', $course->materials->count()) }}</span>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <h2 style="font-size: 1.05rem;">Course details</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tutor.courses.update', $course) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('tutor.courses._form', ['course' => $course])

                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">Save details</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card" style="margin-top: 20px;">
                <div class="card-head" style="align-items: center;">
                    <div>
                        <h2 style="font-size: 1.05rem;">Lessons</h2>
                        <p class="tiny muted" style="margin-top: 2px;">Ordered from first to last. A lesson can have one video.</p>
                    </div>
                    <a class="btn btn-sm btn-primary" href="{{ route('tutor.lessons.create', $course) }}">Add lesson</a>
                </div>

                @if ($course->lessons->isEmpty())
                    <div class="empty-state">
                        <h3>No lessons yet</h3>
                        <p>Add the first lesson so students have somewhere to start.</p>
                    </div>
                @else
                    <ul class="manage-list">
                        @foreach ($course->lessons as $lesson)
                            <li class="manage-row">
                                <span class="lesson-number {{ $lesson->is_free ? 'is-free' : '' }}">{{ $loop->iteration }}</span>
                                <div class="manage-main">
                                    <div class="cluster" style="gap: 8px;">
                                        <span class="small" style="font-weight: 600;">{{ $lesson->title }}</span>
                                        @if ($lesson->is_free)
                                            <span class="badge badge-blue">Free preview</span>
                                        @endif
                                    </div>
                                    <div class="tiny muted">
                                        {{ $lesson->duration_minutes ? $lesson->duration_minutes.' min' : 'No duration set' }}
                                        · {{ $lesson->hasVideo() ? 'Video uploaded' : 'No video' }}
                                        · position {{ $lesson->position }}
                                    </div>
                                </div>
                                <div class="manage-actions">
                                    <a class="btn btn-sm" href="{{ route('tutor.lessons.edit', $lesson) }}">Edit</a>
                                    <form method="POST" action="{{ route('tutor.lessons.destroy', $lesson) }}"
                                          onsubmit="return confirm('Delete the lesson “{{ $lesson->title }}”?');">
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

            <div class="card" style="margin-top: 20px;">
                <div class="card-head" style="align-items: center;">
                    <div>
                        <h2 style="font-size: 1.05rem;">Quizzes</h2>
                        <p class="tiny muted" style="margin-top: 2px;">Auto-graded questions students answer after the lessons.</p>
                    </div>
                    <a class="btn btn-sm btn-primary" href="{{ route('tutor.quizzes.create', $course) }}">Add quiz</a>
                </div>

                @if ($course->quizzes->isEmpty())
                    <div class="empty-state">
                        <h3>No quizzes yet</h3>
                        <p>Add a quiz to check what students learned.</p>
                        <p style="margin-top: 16px;">
                            <a class="btn btn-primary btn-sm" href="{{ route('tutor.quizzes.create', $course) }}">Create the first quiz</a>
                        </p>
                    </div>
                @else
                    <ul class="manage-list">
                        @foreach ($course->quizzes as $quiz)
                            <li class="manage-row">
                                <span class="resource-icon">Q</span>
                                <div class="manage-main">
                                    <div class="small" style="font-weight: 600;">{{ $quiz->title }}</div>
                                    <div class="tiny muted">
                                        {{ $quiz->questions_count }} {{ Str::plural('question', $quiz->questions_count) }}
                                        · pass mark {{ $quiz->pass_mark }}%
                                        @if ($quiz->lesson) · {{ $quiz->lesson->title }} @endif
                                    </div>
                                </div>
                                <div class="manage-actions">
                                    <a class="btn btn-sm" href="{{ route('tutor.quizzes.edit', $quiz) }}">Edit</a>
                                    <form method="POST" action="{{ route('tutor.quizzes.destroy', $quiz) }}"
                                          onsubmit="return confirm('Delete “{{ $quiz->title }}” and all of its questions?');">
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

            <div class="card" style="margin-top: 20px;">
                <div class="card-head">
                    <div>
                        <h2 style="font-size: 1.05rem;">Study materials</h2>
                        <p class="tiny muted" style="margin-top: 2px;">PDF, DOC, DOCX, PPT, PPTX, ZIP or TXT up to 20 MB.</p>
                    </div>
                </div>
                <div class="card-body">
                    <form class="upload-form" method="POST" action="{{ route('tutor.materials.store', $course) }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="field {{ $errors->has('material_title') ? 'has-error' : '' }}">
                            <label for="material-title">Title</label>
                            <input id="material-title" type="text" name="material_title" class="input"
                                   value="{{ old('material_title') }}" maxlength="255" required placeholder="Project checklist">
                            @error('material_title') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label for="material-lesson">Attach to</label>
                            <select id="material-lesson" name="lesson_id" class="select">
                                <option value="">Whole course</option>
                                @foreach ($course->lessons as $lesson)
                                    <option value="{{ $lesson->id }}" @selected((string) old('lesson_id') === (string) $lesson->id)>
                                        {{ $lesson->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field {{ $errors->has('file') ? 'has-error' : '' }}">
                            <label for="material-file">File</label>
                            <input id="material-file" type="file" name="file" class="file-input" required
                                   accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.txt">
                            @error('file') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <button class="btn btn-primary" type="submit">Upload</button>
                    </form>

                    @if ($course->materials->isNotEmpty())
                        <hr>
                        <ul class="manage-list">
                            @foreach ($course->materials as $material)
                                <li class="manage-row" style="padding: 12px 0;">
                                    <span class="resource-icon">{{ $material->extension() ?: 'file' }}</span>
                                    <div class="manage-main">
                                        <div class="small" style="font-weight: 600;">{{ $material->title }}</div>
                                        <div class="tiny muted">
                                            {{ $material->humanSize() }}
                                            · {{ $material->lesson?->title ?? 'Whole course' }}
                                        </div>
                                    </div>
                                    <div class="manage-actions">
                                        <a class="btn btn-sm" href="{{ route('materials.download', $material) }}">Download</a>
                                        <form method="POST" action="{{ route('tutor.materials.destroy', $material) }}"
                                              onsubmit="return confirm('Remove “{{ $material->title }}”?');">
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
            </div>

            <div class="card danger-zone" style="margin-top: 20px;">
                <div class="card-head">
                    <h2 style="font-size: 1.05rem;">Delete this course</h2>
                </div>
                <div class="card-body spread" style="flex-wrap: wrap;">
                    <p class="small muted" style="max-width: 52ch;">
                        Deleting removes the course, every lesson, uploaded video, study material and quiz,
                        plus all student enrolments.
                    </p>
                    <form method="POST" action="{{ route('tutor.courses.destroy', $course) }}"
                          onsubmit="return confirm('Delete “{{ $course->title }}” and all of its content? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete course</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
