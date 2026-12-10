@extends('layouts.app')

@section('title', 'Add student')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Add student</h1>
    <p class="mb-6 mt-1 text-sm text-gray-500">Enter the student's details below.</p>

    @include('student.form', [
        'action' => route('students.store'),
        'method' => 'POST',
    ])
@endsection
