<x-layouts.app title="Create Student">
    <div class="page-header compact flex-col items-start gap-4">
        <div>
            <p class="eyebrow">Students</p>
            <h1>Create student</h1>
        </div>
    </div>

    <form action="{{ route('students.store') }}" method="POST" class="record-form w-full min-w-0 p-4 sm:p-7">
        @csrf
        <x-students.form :student="$student ?? null" />

        <div class="form-actions gap-3">
            <button type="submit" class="btn">Create student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</x-layouts.app>
