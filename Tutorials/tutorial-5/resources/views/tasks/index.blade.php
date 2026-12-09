@extends('layouts.app')


@section('content')


    <h1 class="text-2xl font-bold mb-4 text-[#1f2937]">Task Manager</h1>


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
            class="my-2 w-full rounded-lg border border-gray-300 p-2"
        >


        <textarea
            name="description"
            placeholder="Task description"
            class="my-2 min-h-24 w-full rounded-lg border border-gray-300 p-2"
        ></textarea>


        <select 
        class="my-2 w-full rounded-lg border border-gray-300 p-2"
        name="status">


            <option value="pending">Pending</option>


            <option value="in_progress">In Progress</option>


            <option value="completed">Completed</option>


        </select>


        <input
            type="date"
            name="due_date"
            class="my-[8px] w-full rounded-[5px] border border-[#ccc] p-[10px]"
        >


        <button type="submit" class="cursor-pointer rounded-[5px] bg-[#2563eb] px-[16px] py-[10px] text-white">
            Create Task
        </button>


    </form>


    <hr class="my-[25px] border-t border-[#ddd]">


    <h2>Tasks</h2>


    <input
        type="search"
        id="search"
        placeholder="Search tasks..."
        class="my-[8px] w-full rounded-[5px] border border-[#ccc] p-[10px]"
    >


    <table class="mt-[20px] w-full border-collapse [&_th]:bg-[#f3f4f6] [&_:is(th,td)]:border [&_:is(th,td)]:border-[#ddd] [&_:is(th,td)]:p-[12px] [&_:is(th,td)]:text-left">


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
                        <span @class([
                            'inline-block rounded-[15px] px-[10px] py-[5px] text-[12px]',
                            'bg-[#fef3c7] text-[#92400e]' => $task->status === 'pending',
                            'bg-[#dbeafe] text-[#1e40af]' => $task->status === 'in_progress',
                            'bg-[#dcfce7] text-[#166534]' => $task->status === 'completed',
                        ])>
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>


                    <td>
                        {{ $task->due_date
                            ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y')
                            : 'Not set' }}
                    </td>


                    <td>


                        <div class="flex gap-[5px]">


                            <button
                                type="button"
                                class="cursor-pointer rounded-[5px] bg-[#dc2626] px-[16px] py-[10px] text-white"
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


                        <div class="p-[20px] text-center">
                            <h3>No tasks yet</h3>
                            <p>Create your first task above.</p>
                        </div>


                    </td>


                </tr>


            @endforelse


        </tbody>


    </table>


    <!-- Delete Confirmation Modal -->


    <div id="task-modal" class="fixed inset-0 z-[1000] hidden items-center justify-center bg-black/50 p-[20px]">


        <div class="w-[450px] max-w-full rounded-[10px] bg-white p-[20px]">


            <div class="flex items-center justify-between">


                <h2>Confirm Delete</h2>


                <button
                    type="button"
                    class="cursor-pointer rounded-[5px] bg-[#e5e7eb] px-[16px] py-[10px] text-[20px]"
                    data-modal-close
                    aria-label="Close"
                >
                    &times;
                </button>


            </div>


            <div class="mt-[15px]" data-modal-body>


                <!-- Dynamic content loaded using Fetch -->


            </div>


        </div>


    </div>


@endsection


@push('scripts')


    <script src="{{ asset('js/tasks.js') }}"></script>


@endpush