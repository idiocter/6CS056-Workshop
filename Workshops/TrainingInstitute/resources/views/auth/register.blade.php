<x-layouts.app title="Register">
    <div class="page-header compact flex-col items-start gap-4">
        <h1>Create an account</h1>
    </div>

    <form action="{{ route('register') }}" method="POST" class="record-form w-full min-w-0 max-w-lg p-4 sm:p-7">
        @csrf
        <x-form-input name="name" label="Name" autocomplete="name" required />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" minlength="8" required />
        <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" minlength="8" required />

        <div class="form-actions gap-3">
            <button type="submit" class="btn">Register</button>
            <a href="{{ route('login') }}">Already have an account?</a>
        </div>
    </form>
</x-layouts.app>
