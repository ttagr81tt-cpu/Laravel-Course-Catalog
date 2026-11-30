@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <h2>{{ $course->title }}</h2>
    <p>{{ $course->description }}</p>
    <p>
        <strong>Instructor:</strong>
        @if ($course->instructor)
            {{ $course->instructor->name }}
        @else
            Not assigned
        @endif
    </p>
    <p><a href="{{ route('courses.index') }}">Back to courses</a></p>
@endsection