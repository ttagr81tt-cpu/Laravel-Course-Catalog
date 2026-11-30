<div class="course">
    <h2><a href="{{ route('courses.show', $course->id) }}">{{ $course->title }}</a></h2>
    <p>{{ $course->description }}</p>
    <p class="muted">
        Instructor:
        @if ($course->instructor)
            {{ $course->instructor->name }}
        @else
            Not assigned
        @endif
    </p>
</div>