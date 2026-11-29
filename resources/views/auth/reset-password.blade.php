@component('layouts.app', ['title' => 'Reset Password - CampusBite'])
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-zinc-200">
        <h1 class="text-2xl font-bold mb-6">Reset Your Password</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">
            <flux:input label="Email Address" type="email" name="email" :value="old('email', request()->query->getString('email'))" autocomplete="email" required />
            <flux:input label="New Password" type="password" name="password" autocomplete="new-password" required />
            <flux:input label="Confirm New Password" type="password" name="password_confirmation" autocomplete="new-password" required />
            <flux:button type="submit" variant="primary" class="w-full">Reset Password</flux:button>
        </form>
    </div>
@endcomponent
