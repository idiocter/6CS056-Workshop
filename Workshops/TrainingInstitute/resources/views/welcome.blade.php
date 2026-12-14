<x-layouts.app title="Home">
    <section class="hero p-5 sm:p-8">
        <p class="eyebrow">Workshop 6</p>
        <h1>Training Institute Management System</h1>
        <p>Manage student records and course information from one place.</p>
    </section>

    <div class="home-grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
        <a href="{{ route('students.index') }}" class="home-card">
            <span class="home-card-label">Students</span>
            <span>View and maintain student records.</span>
        </a>
        <a href="{{ route('courses.index') }}" class="home-card">
            <span class="home-card-label">Courses</span>
            <span>View and maintain the course catalogue.</span>
        </a>
    </div>
</x-layouts.app>
