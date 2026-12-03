<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = $request->user()->role === 'admin'
            ? Course::query()->with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search', ''));
        $search = mb_substr($search, 0, 255);

        $query = $request->user()->role === 'admin'
            ? Course::query()->with('user')
            : $request->user()->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        $courses = $query
            ->latest()
            ->get([
                'id',
                'user_id',
                'name',
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ]);

        $courses = $courses->map(function (Course $course) use ($request) {
            $result = [
                'id' => $course->id,
                'name' => $course->name,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
                'is_active' => $course->is_active,
            ];

            if ($request->user()->role === 'admin') {
                $result['user'] = [
                    'name' => $course->user?->name,
                ];
            }

            return $result;
        });

        return response()->json([
            'courses' => $courses,
        ]);
    }

    public function create(): View
    {
        return view('course.create', ['course' => new Course(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Get the validation rules for course forms.
     *
     * @return array<string, array<int, string|Rule>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'decimal:0,2', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
