@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Students</h1>
            <p class="muted">Student records are shared across the institute. All authenticated users can manage them.</p>
        </div>
        <a class="button" href="{{ route('students.create') }}">Add student</a>
    </div>

    <div class="search-panel">
        <label for="student-search">Search students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
        >
    </div>
    <p id="student-search-status" class="empty-state notice-error" role="alert" hidden></p>

    <div class="table-wrap">
        <table
            id="student-table"
            data-data-url="{{ route('students.data') }}"
            data-view-url="{{ route('students.show', ['student' => '__STUDENT_ID__']) }}"
            data-edit-url="{{ route('students.edit', ['student' => '__STUDENT_ID__']) }}"
            data-delete-url="{{ route('students.destroy', ['student' => '__STUDENT_ID__']) }}"
            data-csrf="{{ csrf_token() }}"
        >
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                <tr>
                    <td colspan="5" class="empty-state">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" class="button button-secondary" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="button button-secondary" disabled>Next</button>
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
                    appendTextCell(row, String(student.id));
                    appendTextCell(row, student.name ?? '');
                    appendTextCell(row, student.email ?? '');
                    appendTextCell(row, student.phone ?? '');

                    const actionsCell = document.createElement('td');
                    const actions = document.createElement('div');
                    actions.className = 'actions';
                    const viewUrl = table.dataset.viewUrl.replace('__STUDENT_ID__', encodeURIComponent(student.id));
                    const editUrl = table.dataset.editUrl.replace('__STUDENT_ID__', encodeURIComponent(student.id));
                    const deleteUrl = table.dataset.deleteUrl.replace('__STUDENT_ID__', encodeURIComponent(student.id));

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
