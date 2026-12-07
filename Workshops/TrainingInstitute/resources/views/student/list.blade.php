@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <section data-async-list data-url="{{ route('students.data') }}">
        <div class="page-header">
            <div>
                <p class="eyebrow">Records</p>
                <h1>Students</h1>
            </div>
            <a href="{{ route('students.create') }}" class="btn">Create student</a>
        </div>

        <div class="form-group">
            <label for="student-search">Search students</label>
            <input type="search" class="form-control" id="student-search" data-search maxlength="255">
        </div>
        <p data-list-status role="status"></p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col" class="actions-column">Actions</th>
                    </tr>
                </thead>
                <tbody data-list-rows>
                    <tr><td colspan="5" class="empty-state">Loading students…</td></tr>
                </tbody>
            </table>
        </div>

        <nav aria-label="Student pagination">
            <button class="btn btn-secondary" type="button" data-previous disabled>Previous</button>
            <span data-page>Page 1</span>
            <button class="btn btn-secondary" type="button" data-next disabled>Next</button>
        </nav>
    </section>
    <script src="{{ asset('js/async-list.js') }}" defer></script>
@endsection
