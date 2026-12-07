@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <section data-async-list data-url="{{ route('courses.search') }}">
        <div class="page-header">
            <div>
                <p class="eyebrow">Catalogue</p>
                <h1>Courses</h1>
            </div>
            <a href="{{ route('courses.create') }}" class="btn">Create course</a>
        </div>

        <div class="form-group">
            <label for="course-search">Search courses</label>
            <input type="search" class="form-control" id="course-search" data-search maxlength="255">
        </div>
        <p data-list-status role="status"></p>

        <div class="table-wrap">
            <table>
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
                <tbody data-list-rows>
                    @include('course.rows')
                </tbody>
            </table>
        </div>
    </section>
    <script src="{{ asset('js/async-list.js') }}" defer></script>
@endsection
