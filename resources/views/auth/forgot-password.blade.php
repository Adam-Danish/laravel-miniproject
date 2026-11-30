@component('layouts.app', ['title' => 'Forgot Password - CampusBite'])
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-zinc-200">
        <h1 class="text-2xl font-bold mb-2">Forgot your password?</h1>
        <p class="text-sm text-zinc-500 mb-6">Enter your email address to request a password reset link.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <flux:input label="Email Address" type="email" name="email" :value="old('email')" autocomplete="email" required autofocus />
            <flux:button type="submit" variant="primary" class="w-full">Send Reset Link</flux:button>
        </form>
    </div>
@endcomponent
