@php($lesson = $lesson ?? null)

<div class="field {{ $errors->has('title') ? 'has-error' : '' }}">
    <label for="title">Lesson title</label>
    <input id="title" type="text" name="title" class="input"
           value="{{ old('title', $lesson->title ?? '') }}" maxlength="255" required
           placeholder="e.g. HTML foundations">
    @error('title') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('summary') ? 'has-error' : '' }}">
    <label for="summary">Short summary</label>
    <input id="summary" type="text" name="summary" class="input"
           value="{{ old('summary', $lesson->summary ?? '') }}" maxlength="500"
           placeholder="One line describing what this lesson covers.">
    @error('summary') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field {{ $errors->has('content') ? 'has-error' : '' }}">
    <label for="content">Lesson notes</label>
    <textarea id="content" name="content" class="textarea" rows="8"
              placeholder="Written notes students can read alongside the video.">{{ old('content', $lesson->content ?? '') }}</textarea>
    @error('content') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field {{ $errors->has('duration_minutes') ? 'has-error' : '' }}">
        <label for="duration_minutes">Duration (minutes)</label>
        <input id="duration_minutes" type="number" name="duration_minutes" class="input" min="1" max="600"
               value="{{ old('duration_minutes', $lesson->duration_minutes ?? '') }}" placeholder="18">
        @error('duration_minutes') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field {{ $errors->has('position') ? 'has-error' : '' }}">
        <label for="position">Position</label>
        <input id="position" type="number" name="position" class="input" min="0" max="999"
               value="{{ old('position', $lesson->position ?? $nextPosition ?? '') }}">
        <div class="hint">Lower numbers appear first.</div>
        @error('position') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label class="checkbox">
        <input type="checkbox" name="is_free" value="1" @checked(old('is_free', $lesson->is_free ?? false))>
        Free preview — visitors can open this lesson without enrolling
    </label>
</div>

<div class="field {{ $errors->has('video') ? 'has-error' : '' }}">
    <label for="video">Lesson video <span class="muted" style="font-weight: 400;">(optional)</span></label>
    <input id="video" type="file" name="video" class="file-input" accept="video/mp4,video/webm,video/quicktime">
    <div class="hint">MP4, WebM or MOV, up to 100 MB. Stored on this server.</div>
    @error('video') <div class="error">{{ $message }}</div> @enderror

    @if (! empty($lesson?->video_path))
        <div style="margin-top: 14px;">
            <video controls preload="metadata" style="width: 100%; max-width: 480px; border-radius: 12px; border: 1px solid var(--border);"
                   src="{{ Storage::disk('public')->url($lesson->video_path) }}"></video>
            <label class="checkbox" style="margin-top: 10px;">
                <input type="checkbox" name="remove_video" value="1">
                Remove the current video
            </label>
        </div>
    @endif
</div>
