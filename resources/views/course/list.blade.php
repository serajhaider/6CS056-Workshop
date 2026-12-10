@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            @if (auth()->user()->role === 'admin')
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Administrator view: all users' courses are shown, and you can manage any course.</p>
            @else
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Regular user view: only your courses are shown. You can manage your own courses, not another user's.</p>
            @endif
        </div>
        <a class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white no-underline hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('courses.create') }}">Add course</a>
    </div>

    <div class="mb-5 grid max-w-md gap-2">
        <label for="course-search" class="text-sm font-semibold text-gray-800">Search courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>
    <p id="course-search-status" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert" hidden></p>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[700px] border-collapse text-sm"
            id="course-table"
            data-search-url="{{ route('courses.search') }}"
            data-view-url="{{ route('courses.show', ['course' => '__COURSE_ID__']) }}"
            data-edit-url="{{ route('courses.edit', ['course' => '__COURSE_ID__']) }}"
            data-delete-url="{{ route('courses.destroy', ['course' => '__COURSE_ID__']) }}"
            data-csrf="{{ csrf_token() }}"
            data-is-admin="{{ auth()->user()->role === 'admin' ? '1' : '0' }}"
        >
            <thead>
                <tr>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">ID</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Name</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Owner</th>
                    @endif
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Duration</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Fee</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Difficulty</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Status</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 align-top">{{ $course->id }}</td>
                        <td class="px-4 py-3 align-top font-medium text-gray-900">{{ $course->name }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td class="px-4 py-3 align-top">{{ $course->user->name }}</td>
                        @endif
                        <td class="px-4 py-3 align-top whitespace-nowrap">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3 align-top whitespace-nowrap">{{ number_format((float) $course->fee, 2) }}</td>
                        <td class="px-4 py-3 align-top">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3 align-top">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="px-4 py-3 align-top whitespace-nowrap">
                            <div class="flex flex-wrap items-center gap-3">
                                <a class="font-semibold text-blue-700 no-underline hover:text-blue-900 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="font-semibold text-blue-700 no-underline hover:text-blue-900 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cursor-pointer font-semibold text-red-700 hover:text-red-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="px-4 py-8 text-center text-gray-500">
                            No {{ auth()->user()->role === 'admin' ? 'courses exist' : 'courses belong to you yet' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('course-search');
            const tableBody = document.getElementById('course-results');
            const table = document.getElementById('course-table');
            const status = document.getElementById('course-search-status');
            let searchTimeout;
            let courseController = null;

            function showStatus(message) {
                status.textContent = message;
                status.hidden = false;
            }

            function hideStatus() {
                status.textContent = '';
                status.hidden = true;
            }

            function appendTextCell(row, value) {
                const cell = document.createElement('td');
                cell.className = 'px-4 py-3 align-top';
                cell.textContent = value;
                row.appendChild(cell);
            }

            function buildTableRow(course) {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100 hover:bg-gray-50';
                appendTextCell(row, String(course.id));
                appendTextCell(row, course.name ?? '');

                if (table.dataset.isAdmin === '1') {
                    appendTextCell(row, course.user?.name ?? '');
                }

                appendTextCell(row, `${course.duration} weeks`);
                appendTextCell(row, Number(course.fee).toFixed(2));
                appendTextCell(row, course.difficulty ?? '');
                appendTextCell(row, course.is_active ? 'Active' : 'Inactive');

                const actionsCell = document.createElement('td');
                actionsCell.className = 'px-4 py-3 align-top whitespace-nowrap';
                const actions = document.createElement('div');
                actions.className = 'flex flex-wrap items-center gap-3';

                const viewUrl = table.dataset.viewUrl.replace('__COURSE_ID__', encodeURIComponent(course.id));
                const editUrl = table.dataset.editUrl.replace('__COURSE_ID__', encodeURIComponent(course.id));
                const deleteUrl = table.dataset.deleteUrl.replace('__COURSE_ID__', encodeURIComponent(course.id));

                const viewLink = document.createElement('a');
                viewLink.href = viewUrl;
                viewLink.textContent = 'View';
                viewLink.className = 'font-semibold text-blue-700 no-underline hover:text-blue-900 hover:underline';

                const editLink = document.createElement('a');
                editLink.href = editUrl;
                editLink.textContent = 'Edit';
                editLink.className = 'font-semibold text-blue-700 no-underline hover:text-blue-900 hover:underline';

                const deleteForm = document.createElement('form');
                deleteForm.action = deleteUrl;
                deleteForm.method = 'POST';

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = table.dataset.csrf;

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                const deleteButton = document.createElement('button');
                deleteButton.type = 'submit';
                deleteButton.className = 'cursor-pointer font-semibold text-red-700 hover:text-red-900 hover:underline';
                deleteButton.textContent = 'Delete';
                deleteButton.addEventListener('click', function (event) {
                    if (!window.confirm('Delete this course?')) {
                        event.preventDefault();
                    }
                });

                deleteForm.append(csrfInput, methodInput, deleteButton);
                actions.append(viewLink, editLink, deleteForm);
                actionsCell.appendChild(actions);
                row.appendChild(actionsCell);

                return row;
            }

            function renderCourses(courses) {
                tableBody.replaceChildren();

                if (!Array.isArray(courses) || courses.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = table.dataset.isAdmin === '1' ? 8 : 7;
                    cell.className = 'empty-state';
                    cell.textContent = 'No courses found.';
                    row.appendChild(cell);
                    tableBody.appendChild(row);
                    return;
                }

                courses.forEach(function (course) {
                    tableBody.appendChild(buildTableRow(course));
                });
            }

            async function searchCourses(search) {
                if (courseController) {
                    courseController.abort();
                }
                courseController = new AbortController();

                const params = new URLSearchParams();
                params.set('search', search);

                try {
                    const response = await fetch(`${table.dataset.searchUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: courseController.signal,
                    });

                    if (!response.ok) {
                        throw new Error('Unable to search courses.');
                    }

                    let data;
                    try {
                        data = await response.json();
                    } catch (error) {
                        throw new Error('The course search response was invalid.');
                    }

                    if (!data || !Array.isArray(data.courses)) {
                        throw new Error('The course search response was invalid.');
                    }

                    hideStatus();
                    renderCourses(data.courses);
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    showStatus(error.message || 'A network error occurred while searching courses.');
                    tableBody.replaceChildren();
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = table.dataset.isAdmin === '1' ? 8 : 7;
                    cell.className = 'empty-state';
                    cell.textContent = 'Courses could not be loaded.';
                    row.appendChild(cell);
                    tableBody.appendChild(row);
                }
            }

            searchInput.addEventListener('input', function () {
                const search = searchInput.value;
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () {
                    searchCourses(search);
                }, 300);
            });
        });
    </script>
@endsection
