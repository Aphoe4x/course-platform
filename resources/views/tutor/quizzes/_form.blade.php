@php($quiz = $quiz ?? null)

<div class="field {{ $errors->has('title') ? 'has-error' : '' }}">
    <label for="quiz-title">Quiz title</label>
    <input id="quiz-title" type="text" name="title" class="input"
           value="{{ old('title', $quiz->title ?? '') }}" maxlength="255" required
           placeholder="e.g. HTML foundations quiz">
    @error('title') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('description') ? 'has-error' : '' }}">
    <label for="quiz-description">Description <span class="muted" style="font-weight: 400;">(optional)</span></label>
    <textarea id="quiz-description" name="description" class="textarea" rows="3"
              placeholder="What this quiz checks and when students should take it.">{{ old('description', $quiz->description ?? '') }}</textarea>
    @error('description') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field {{ $errors->has('pass_mark') ? 'has-error' : '' }}">
        <label for="quiz-pass-mark">Pass mark (%)</label>
        <input id="quiz-pass-mark" type="number" name="pass_mark" class="input" min="0" max="100"
               value="{{ old('pass_mark', $quiz->pass_mark ?? 60) }}" required>
        @error('pass_mark') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field {{ $errors->has('lesson_id') ? 'has-error' : '' }}">
        <label for="quiz-lesson">Attach to lesson <span class="muted" style="font-weight: 400;">(optional)</span></label>
        <select id="quiz-lesson" name="lesson_id" class="select">
            <option value="">Whole course</option>
            @foreach ($lessons as $lesson)
                <option value="{{ $lesson->id }}" @selected((string) old('lesson_id', $quiz->lesson_id ?? '') === (string) $lesson->id)>
                    {{ $lesson->title }}
                </option>
            @endforeach
        </select>
        @error('lesson_id') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
