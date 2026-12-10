@extends('layouts.app')

@section('title', 'Add course')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Add course</h1>
    <p class="mb-6 mt-1 text-sm text-gray-500">Enter the course details below.</p>

    @include('course.form', [
        'action' => route('courses.store'),
        'method' => 'POST',
    ])
@endsection
