@extends('layouts.app')


@section('content')


    <h1 class="text-2xl font-bold mb-4">Task Manager</h1>


    <p class="text-gray-600 mb-4">Laravel + SQLite + JavaScript Fetch</p>


    @if(session('success'))
        <div class="my-4 rounded bg-green-100 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="my-4 rounded bg-red-100 p-4 text-red-800">


            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>


        </div>
    @endif


    <h2 class="text-xl font-bold mb-4 text-center">Create Task</h2>


    <form method="POST" action="{{ route('tasks.store') }}">


        @csrf


        <input
            type="text"
            name="title"
            placeholder="Task title"
            required
            class = "w-full my-2 border-gray-300 rounded-lg p-2"
        >


        <textarea
            name="description"
            placeholder="Task description"
            class = "w-full my-2 border-gray-300 rounded-lg min-h-24 p-2"
        ></textarea>


        <select 
        class = "w-full my-2 border-gray-300 rounded-lg p-2"
        name="status">


            <option value="pending">Pending</option>


            <option value="in_progress">In Progress</option>


            <option value="completed">Completed</option>


        </select>


        <input
            type="date"
            name="due_date"
        >


        <button type="submit" class="btn-primary">
            Create Task
        </button>


    </form>


    <hr>


    <h2>Tasks</h2>


    <input
        type="search"
        id="search"
        placeholder="Search tasks..."
    >


    <table>


        <thead>


            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>


        </thead>


        <tbody>


            @forelse($tasks as $task)


                <tr data-task-id="{{ $task->id }}">


                    <td>
                        <strong>{{ $task->title }}</strong>
                    </td>


                    <td>
                        <span class="badge badge-{{ $task->status }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>


                    <td>
                        {{ $task->due_date
                            ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y')
                            : 'Not set' }}
                    </td>


                    <td>


                        <div class="actions">


                            <button
                                type="button"
                                class="btn-danger"
                                data-id="{{ $task->id }}"
                                onclick="openDeleteModal(this)"
                            >
                                Delete
                            </button>


                        </div>


                    </td>


                </tr>


            @empty


                <tr>


                    <td colspan="4">


                        <div class="empty-state">
                            <h3>No tasks yet</h3>
                            <p>Create your first task above.</p>
                        </div>


                    </td>


                </tr>


            @endforelse


        </tbody>


    </table>


    <!-- Delete Confirmation Modal -->


    <div id="task-modal" class="modal">


        <div class="modal-content">


            <div class="modal-header">


                <h2>Confirm Delete</h2>


                <button
                    type="button"
                    class="modal-close"
                    aria-label="Close"
                >
                    &times;
                </button>


            </div>


            <div class="modal-body">


                <!-- Dynamic content loaded using Fetch -->


            </div>


        </div>


    </div>


@endsection


@push('scripts')


    <script src="{{ asset('js/tasks.js') }}"></script>


@endpush