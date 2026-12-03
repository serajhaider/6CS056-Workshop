@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Courses</h1>
            @if (auth()->user()->role === 'admin')
                <p class="muted">Administrator view: all users' courses are shown, and you can manage any course.</p>
            @else
                <p class="muted">Regular user view: only your courses are shown. You can manage your own courses, not another user's.</p>
            @endif
        </div>
        <a class="button" href="{{ route('courses.create') }}">Add course</a>
    </div>

    <div class="search-panel">
        <label for="course-search">Search courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>
    <p id="course-search-status" class="empty-state notice-error" role="alert" hidden></p>

    <div class="table-wrap">
        <table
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
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    @if (auth()->user()->role === 'admin')
                        <th scope="col">Owner</th>
                    @endif
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Difficulty</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        @if (auth()->user()->role === 'admin')
                            <td>{{ $course->user->name }}</td>
                        @endif
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('courses.show', $course) }}">View</a>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="link-button" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="empty-state">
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
                cell.textContent = value;
                row.appendChild(cell);
            }

            function buildTableRow(course) {
                const row = document.createElement('tr');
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
                const actions = document.createElement('div');
                actions.className = 'actions';

                const viewUrl = table.dataset.viewUrl.replace('__COURSE_ID__', encodeURIComponent(course.id));
                const editUrl = table.dataset.editUrl.replace('__COURSE_ID__', encodeURIComponent(course.id));
                const deleteUrl = table.dataset.deleteUrl.replace('__COURSE_ID__', encodeURIComponent(course.id));

                const viewLink = document.createElement('a');
                viewLink.href = viewUrl;
                viewLink.textContent = 'View';

                const editLink = document.createElement('a');
                editLink.href = editUrl;
                editLink.textContent = 'Edit';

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
                deleteButton.className = 'link-button';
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
