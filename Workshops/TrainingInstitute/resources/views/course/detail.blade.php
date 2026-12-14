<x-layouts.app :title="$course->name">
    <div class="page-header flex-col items-start gap-4 md:flex-row md:items-end">
        <div>
            <p class="eyebrow">Course #{{ $course->id }}</p>
            <h1>{{ $course->name }}</h1>
        </div>
        <div class="header-actions gap-3">
            <a href="{{ route('courses.edit', $course) }}" class="btn">Edit course</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <dl class="detail-list grid-cols-1 divide-y divide-slate-200 sm:grid-cols-2">
        <div class="detail-wide">
            <dt>Description</dt>
            <dd>{{ $course->description ?: 'Not provided' }}</dd>
        </div>
        <div>
            <dt>Duration</dt>
            <dd>{{ $course->duration }} weeks</dd>
        </div>
        <div>
            <dt>Fee</dt>
            <dd>{{ number_format((float) $course->fee, 2) }}</dd>
        </div>
        <div>
            <dt>Difficulty</dt>
            <dd>{{ $course->difficulty }}</dd>
        </div>
        <div>
            <dt>Status</dt>
            <dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
        </div>
    </dl>
</x-layouts.app>
