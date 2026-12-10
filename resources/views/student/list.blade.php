@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Student records are shared across the institute. All authenticated users can manage them.</p>
        </div>
        <a class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white no-underline hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('students.create') }}">Add student</a>
    </div>

    <div class="mb-5 grid max-w-md gap-2">
        <label for="student-search" class="text-sm font-semibold text-gray-800">Search students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>
    <p id="student-search-status" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert" hidden></p>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[600px] border-collapse text-sm"
            id="student-table"
            data-data-url="{{ route('students.data') }}"
            data-view-url="{{ route('students.show', ['student' => '__STUDENT_ID__']) }}"
            data-edit-url="{{ route('students.edit', ['student' => '__STUDENT_ID__']) }}"
            data-delete-url="{{ route('students.destroy', ['student' => '__STUDENT_ID__']) }}"
            data-csrf="{{ csrf_token() }}"
        >
            <thead>
                <tr>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">ID</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Name</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700" scope="col">Email</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap" scope="col">Phone</th>
                    <th class="border-b border-gray-200 bg-gray-100 px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center justify-end gap-3">
        <button type="button" id="student-previous" class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400" disabled>Previous</button>
        <span id="student-page" class="min-w-16 text-center text-sm font-bold text-gray-700">Page 1</span>
        <button type="button" id="student-next" class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400" disabled>Next</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const table = document.getElementById('student-table');
            const status = document.getElementById('student-search-status');
            const previousButton = document.getElementById('student-previous');
            const nextButton = document.getElementById('student-next');
            const pageLabel = document.getElementById('student-page');
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let searchTimeout;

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

            function renderStudents(students) {
                tableBody.replaceChildren();

                if (!Array.isArray(students) || students.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 5;
                    cell.className = 'empty-state';
                    cell.textContent = 'No students found.';
                    row.appendChild(cell);
                    tableBody.appendChild(row);
                    return;
                }

                students.forEach(function (student) {
                    const row = document.createElement('tr');
                    row.className = 'border-b border-gray-100 hover:bg-gray-50';
                    appendTextCell(row, String(student.id));
                    appendTextCell(row, student.name ?? '');
                    appendTextCell(row, student.email ?? '');
                    appendTextCell(row, student.phone ?? '');

                    const actionsCell = document.createElement('td');
                    actionsCell.className = 'px-4 py-3 align-top whitespace-nowrap';
                    const actions = document.createElement('div');
                    actions.className = 'flex flex-wrap items-center gap-3';
                    const viewUrl = table.dataset.viewUrl.replace('__STUDENT_ID__', encodeURIComponent(student.id));
                    const editUrl = table.dataset.editUrl.replace('__STUDENT_ID__', encodeURIComponent(student.id));
                    const deleteUrl = table.dataset.deleteUrl.replace('__STUDENT_ID__', encodeURIComponent(student.id));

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
                        if (!window.confirm('Delete this student?')) {
                            event.preventDefault();
                        }
                    });

                    deleteForm.append(csrfInput, methodInput, deleteButton);
                    actions.append(viewLink, editLink, deleteForm);
                    actionsCell.appendChild(actions);
                    row.appendChild(actionsCell);
                    tableBody.appendChild(row);
                });
            }

            function updateStudentPagination(currentPage, lastPage) {
                currentStudentPage = currentPage;
                lastStudentPage = lastPage;
                previousButton.disabled = currentStudentPage <= 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;
                pageLabel.textContent = `Page ${currentStudentPage}`;
            }

            async function loadStudents(page = 1) {
                if (studentController) {
                    studentController.abort();
                }
                studentController = new AbortController();

                const params = new URLSearchParams();
                params.set('search', searchInput.value);
                params.set('page', String(page));

                try {
                    const response = await fetch(`${table.dataset.dataUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: studentController.signal,
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load students.');
                    }

                    let data;
                    try {
                        data = await response.json();
                    } catch (error) {
                        throw new Error('The student data response was invalid.');
                    }

                    if (
                        !data ||
                        !Array.isArray(data.students) ||
                        !Number.isInteger(data.current_page) ||
                        !Number.isInteger(data.last_page)
                    ) {
                        throw new Error('The student data response was invalid.');
                    }

                    hideStatus();
                    renderStudents(data.students);
                    updateStudentPagination(data.current_page, data.last_page);
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    showStatus(error.message || 'A network error occurred while loading students.');
                    tableBody.replaceChildren();
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 5;
                    cell.className = 'empty-state';
                    cell.textContent = 'Students could not be loaded.';
                    row.appendChild(cell);
                    tableBody.appendChild(row);
                    updateStudentPagination(1, 1);
                }
            }

            searchInput.addEventListener('input', function () {
                const search = searchInput.value;
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });

            previousButton.addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            nextButton.addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            loadStudents(1);
        });
    </script>
@endsection
