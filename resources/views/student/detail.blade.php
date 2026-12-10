@extends('layouts.app')

@section('title', 'Student details')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Student details</h1>
            <p class="mt-1 text-sm text-gray-500">Student record #{{ $student->id }}</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white no-underline hover:bg-blue-700" href="{{ route('students.edit', $student) }}">Edit student</a>
    </div>

    <dl class="mb-6 grid grid-cols-1 gap-x-6 gap-y-5 rounded-xl border border-gray-200 bg-white p-4 shadow-sm md:grid-cols-2 sm:p-6">
        <div class="min-w-0"><dt class="text-sm font-medium text-gray-500">Name</dt><dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->name }}</dd></div>
        <div class="min-w-0"><dt class="text-sm font-medium text-gray-500">Email</dt><dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->email }}</dd></div>
        <div class="min-w-0"><dt class="text-sm font-medium text-gray-500">Phone</dt><dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->phone }}</dd></div>
        <div class="min-w-0 md:col-span-2"><dt class="text-sm font-medium text-gray-500">Address</dt><dd class="mt-1 whitespace-pre-wrap break-words text-gray-900">{{ $student->address ?: 'Not provided' }}</dd></div>
        <div class="min-w-0"><dt class="text-sm font-medium text-gray-500">Date of birth</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</dd></div>
    </dl>

    <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 no-underline hover:bg-gray-50" href="{{ route('students.index') }}">Back to students</a>
@endsection
