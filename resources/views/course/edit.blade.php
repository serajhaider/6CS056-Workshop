@extends('layouts.app')

@section('title', 'Edit course')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Edit course</h1>
    <p class="mb-6 mt-1 text-sm text-gray-500">Update the details for {{ $course->name }}.</p>

    @include('course.form', [
        'action' => route('courses.update', $course),
        'method' => 'PUT',
    ])
@endsection
