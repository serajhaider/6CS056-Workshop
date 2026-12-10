@php($course ??= new \App\Models\Course())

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
    <x-form-input label="Course name" name="name" :value="$course->name" required maxlength="255" />

    <x-form-textarea label="Description" name="description" :value="$course->description" rows="4" required maxlength="2000" />

    <x-form-input label="Duration (weeks)" name="duration" type="number" :value="$course->duration" min="1" step="1" required />

    <x-form-input label="Fee" name="fee" type="number" :value="$course->fee" min="0" step="0.01" required />

    <x-form-select label="Difficulty" name="difficulty" required>
            <option value="">Select difficulty</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty) === $difficulty)>
                    {{ $difficulty }}
                </option>
            @endforeach
    </x-form-select>

    <div class="flex items-center gap-3">
        <input type="hidden" name="is_active" value="0">
        <input id="is_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" @checked((bool) old('is_active', $course->is_active))>
        <label for="is_active" class="text-sm font-semibold text-gray-800">Course is active</label>
    </div>

    <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center">
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 no-underline hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('courses.index') }}">Cancel</a>
        <button class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" type="submit">{{ $method === 'POST' ? 'Create course' : 'Save changes' }}</button>
    </div>
    </div>
</form>
