@extends('layouts.app')

@section('title', 'Edit student')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Edit student</h1>
    <p class="mb-6 mt-1 text-sm text-gray-500">Update the details for {{ $student->name }}.</p>

    @include('student.form', [
        'action' => route('students.update', $student),
        'method' => 'PUT',
    ])
@endsection
