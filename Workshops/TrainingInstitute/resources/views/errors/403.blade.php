<x-layouts.app title="Access denied">
    <div class="page-header flex-col items-start gap-4 md:flex-row md:items-end">
        <h1>Access denied</h1>
    </div>
    <p>Your account does not have permission to perform this action.</p>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to courses</a>
</x-layouts.app>
