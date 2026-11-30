@component('layouts.app', ['title' => 'Login - CampusBite'])
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-zinc-200">
        <h1 class="text-2xl font-bold mb-2">Sign In to CampusBite</h1>
        <p class="text-sm text-zinc-500 mb-6">Enter your credentials to continue.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <flux:input label="Email Address" type="email" name="email" :value="old('email')" autocomplete="username" required autofocus />
            <flux:input label="Password" type="password" name="password" autocomplete="current-password" required />
            <flux:button type="submit" variant="primary" class="w-full">Log In</flux:button>
        </form>

        <a href="{{ route('password.request') }}" class="mt-4 inline-block text-sm text-orange-700 hover:underline">Forgot your password?</a>
    </div>
@endcomponent
