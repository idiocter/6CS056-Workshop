<x-layouts.app title="Courses">
    <section data-async-list data-url="{{ route('courses.search') }}">
        <div class="page-header flex-col items-start gap-4 md:flex-row md:items-end">
            <div>
                <p class="eyebrow">Catalogue</p>
                <h1>Courses</h1>
            </div>
            <a href="{{ route('courses.create') }}" class="btn">Create course</a>
        </div>

        <div class="form-group min-w-0">
            <label for="course-search">Search courses</label>
            <input type="search" class="form-control min-w-0 max-w-full" id="course-search" data-search maxlength="255">
        </div>
        <p data-list-status role="status"></p>

        <div class="table-wrap max-w-full overflow-x-auto focus-visible:outline-2 focus-visible:outline-blue-600"
             role="region" aria-label="Courses table" tabindex="0">
            <table class="min-w-max">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Fee</th>
                        <th scope="col">Difficulty</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="actions-column">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" data-list-rows>
                    @include('course.rows')
                </tbody>
            </table>
        </div>
        <template data-row-template>
            <tr>
                <td data-field="id"></td>
                <td class="primary-cell" data-field="name"></td>
                <td data-field="duration"></td>
                <td data-field="fee"></td>
                <td data-field="difficulty"></td>
                <td>
                    <span class="status" data-field="is_active"></span>
                </td>
                <td>
                    <div class="table-actions gap-3">
                        <a href="{{ route('courses.show', '__record__') }}" class="btn btn-secondary btn-small">View</a>
                        <a href="{{ route('courses.edit', '__record__') }}" class="btn btn-secondary btn-small">Edit</a>
                        <x-delete-form :action="route('courses.destroy', '__record__')" />
                    </div>
                </td>
            </tr>
        </template>
        <template data-empty-template>
            <tr>
                <td colspan="7" class="empty-state">No courses found.</td>
            </tr>
        </template>
    </section>
    <script src="{{ asset('js/async-list.js') }}" defer></script>
</x-layouts.app>
