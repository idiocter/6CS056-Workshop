<x-layouts.app title="Students">
    <section data-async-list data-url="{{ route('students.data') }}">
        <div class="page-header flex-col items-start gap-4 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">Records</p>
                <h1>Students</h1>
            </div>
            <a href="{{ route('students.create') }}" class="btn">Create student</a>
        </div>

        <div class="form-group min-w-0">
            <label for="student-search">Search students</label>
            <input type="search" class="form-control min-w-0 max-w-full" id="student-search" data-search maxlength="255">
        </div>
        <p data-list-status role="status"></p>

        <div class="table-wrap max-w-full overflow-x-auto focus-visible:outline-2 focus-visible:outline-blue-600"
             role="region" aria-label="Students table" tabindex="0">
            <table class="min-w-max">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col" class="actions-column">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" data-list-rows>
                </tbody>
            </table>
        </div>

        <nav class="mt-4 flex flex-wrap items-center gap-3" id="student-pagination" aria-label="Student pagination">
            <button class="btn btn-secondary" type="button" id="student-previous" data-previous disabled>Previous</button>
            <span id="student-page" data-page>Page 1</span>
            <button class="btn btn-secondary" type="button" id="student-next" data-next disabled>Next</button>
        </nav>
        <template data-row-template>
            <tr>
                <td data-field="id"></td>
                <td class="primary-cell" data-field="name"></td>
                <td><a data-field="email" data-email></a></td>
                <td data-field="phone"></td>
                <td>
                    <div class="table-actions gap-3">
                        <a href="{{ route('students.show', '__record__') }}" class="btn btn-secondary btn-small">View</a>
                        <a href="{{ route('students.edit', '__record__') }}" class="btn btn-secondary btn-small">Edit</a>
                        <x-delete-form :action="route('students.destroy', '__record__')" />
                    </div>
                </td>
            </tr>
        </template>
        <template data-empty-template>
            <tr>
                <td colspan="5" class="empty-state">No students found.</td>
            </tr>
        </template>
    </section>
    <script src="{{ asset('js/async-list.js') }}" defer></script>
</x-layouts.app>
