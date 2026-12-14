<x-layouts.app title="Log in">
    <div class="page-header compact flex-col items-start gap-4">
        <h1>Log in</h1>
    </div>

    <form action="{{ route('login') }}" method="POST" class="record-form w-full min-w-0 max-w-lg p-4 sm:p-7">
        @csrf
        <x-form-input name="email" label="Email" type="email" autocomplete="username" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

        <div class="form-actions gap-3">
            <button type="submit" class="btn">Log in</button>
            <a href="{{ route('register') }}">Create an account</a>
        </div>
    </form>
</x-layouts.app>
