<x-layouts.app title="Edit Student">
    <div class="page-header compact flex-col items-start gap-4">
        <div>
            <p class="eyebrow">Students</p>
            <h1>Edit student</h1>
        </div>
    </div>

    <form action="{{ route('students.update', $student) }}" method="POST" class="record-form w-full min-w-0 p-4 sm:p-7">
        @csrf
        @method('PUT')
        <x-students.form :student="$student ?? null" />

        <div class="form-actions gap-3">
            <button type="submit" class="btn">Update student</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</x-layouts.app>
