@extends('layouts.app')

@section('title', 'All Courses')

@section('content')
    <h2>All Courses</h2>

    @forelse ($courses as $course)
        <x-course-card :course="$course" />
    @empty
        <p>No courses are available.</p>
    @endforelse
@endsection