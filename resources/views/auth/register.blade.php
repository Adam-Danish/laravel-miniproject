@component('layouts.app', ['title' => 'Register - CampusBite'])
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-zinc-200">
        <h1 class="text-2xl font-bold mb-2">Student Registration</h1>
        <p class="text-sm text-zinc-500 mb-6">Create a CampusBite account to pre-order food.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <flux:input label="Full Name" type="text" name="name" :value="old('name')" autocomplete="name" required />
            <flux:input label="Email Address" type="email" name="email" :value="old('email')" autocomplete="email" required />
            <flux:input label="Password" type="password" name="password" autocomplete="new-password" required />
            <flux:input label="Confirm Password" type="password" name="password_confirmation" autocomplete="new-password" required />
            <flux:button type="submit" variant="primary" class="w-full">Create Student Account</flux:button>
        </form>
    </div>
@endcomponent
