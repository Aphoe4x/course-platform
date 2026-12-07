@if ($course->cover_image)
    <img src="{{ Storage::disk('public')->url($course->cover_image) }}" alt="" loading="lazy">
@else
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 6.5C10.5 5.2 8.6 4.5 6 4.5H3v13h3c2.6 0 4.5.7 6 2 1.5-1.3 3.4-2 6-2h3v-13h-3c-2.6 0-4.5.7-6 2Z"/>
        <path d="M12 6.5v13"/>
    </svg>
@endif
