<nav class="navbar" aria-label="Primary navigation">
    <div class="navbar-inner flex-col gap-1 px-4 py-3 sm:flex-row sm:items-center sm:px-6 sm:py-0">
        <a href="{{ route('home') }}" class="brand">Training Institute</a>
        <div class="nav-links min-w-0 flex-wrap gap-1 sm:gap-2 [&_a]:min-h-11 [&_button]:min-h-11">
            @auth
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
               @if(request()->routeIs('students.*')) aria-current="page" @endif>
                Students
            </a>
            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
               @if(request()->routeIs('courses.*')) aria-current="page" @endif>
                Courses
            </a>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
