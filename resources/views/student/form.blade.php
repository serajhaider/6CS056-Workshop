@php($student ??= new \App\Models\Student())

@if ($errors->any())
    <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
        <p class="font-semibold">Please correct the following errors:</p>
        <ul class="mt-2 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-4 shadow-md sm:p-6 lg:p-8" action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5">
    <x-form-input label="Name" name="name" :value="$student->name" required maxlength="255" />

    <x-form-input label="Email" name="email" type="email" :value="$student->email" required maxlength="255" />

    <x-form-input label="Phone" name="phone" :value="$student->phone" required maxlength="20" />

    <x-form-textarea label="Address (optional)" name="address" :value="$student->address" rows="3" maxlength="500" />

    <x-form-input label="Date of birth (optional)" name="date_of_birth" type="date" :value="$student->date_of_birth?->format('Y-m-d')" />

    <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center">
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 no-underline hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('students.index') }}">Cancel</a>
        <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" type="submit">{{ $method === 'POST' ? 'Create student' : 'Save changes' }}</button>
    </div>
    </div>
</form>
