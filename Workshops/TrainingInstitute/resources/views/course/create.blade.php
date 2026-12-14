<x-layouts.app title="Create Course">
    <div class="page-header compact flex-col items-start gap-4">
        <div>
            <p class="eyebrow">Courses</p>
            <h1>Create course</h1>
        </div>
    </div>

    <form action="{{ route('courses.store') }}" method="POST" class="record-form w-full min-w-0 p-4 sm:p-7">
        @csrf
        <x-courses.form :course="$course ?? null" />

        <div class="form-actions gap-3">
            <button type="submit" class="btn">Create course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</x-layouts.app>
