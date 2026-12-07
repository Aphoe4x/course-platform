@php($course = $course ?? null)

<div class="field {{ $errors->has('title') ? 'has-error' : '' }}">
    <label for="title">Course title</label>
    <input id="title" type="text" name="title" class="input"
           value="{{ old('title', $course->title ?? '') }}" maxlength="255" required
           placeholder="e.g. Practical Web Development">
    @error('title') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('summary') ? 'has-error' : '' }}">
    <label for="summary">Short summary</label>
    <input id="summary" type="text" name="summary" class="input"
           value="{{ old('summary', $course->summary ?? '') }}" maxlength="500" required
           placeholder="One sentence that tells a student what they will build.">
    <div class="hint">Shown on the catalogue card. Up to 500 characters.</div>
    @error('summary') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('description') ? 'has-error' : '' }}">
    <label for="description">About this course</label>
    <textarea id="description" name="description" class="textarea" rows="8"
              placeholder="What the course covers, who it is for, and what the student will have at the end.">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field {{ $errors->has('level') ? 'has-error' : '' }}">
        <label for="level">Level</label>
        <select id="level" name="level" class="select" required>
            @foreach (['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'] as $value => $label)
                <option value="{{ $value }}" @selected(old('level', $course->level ?? 'beginner') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('level') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field {{ $errors->has('cover_image') ? 'has-error' : '' }}">
        <label for="cover_image">Cover image <span class="muted" style="font-weight: 400;">(optional)</span></label>
        <input id="cover_image" type="file" name="cover_image" class="file-input" accept="image/jpeg,image/png,image/webp">
        <div class="hint">JPG, PNG or WebP, up to 2 MB. A plain cover is used if you skip this.</div>
        @error('cover_image') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

@if (! empty($course?->cover_image))
    <div class="current-file">
        <span class="badge">Current cover</span>
        <a href="{{ Storage::disk('public')->url($course->cover_image) }}" target="_blank" rel="noopener">Open image</a>
        <span class="muted">— uploading a new one replaces it.</span>
    </div>
@endif
