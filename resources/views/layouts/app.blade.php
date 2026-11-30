<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'CampusBite' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">
        <header class="bg-white border-b border-zinc-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <a href="{{ route(auth()->check() ? 'home' : 'menu.index') }}" class="text-xl font-bold tracking-tight text-orange-600">CampusBite</a>
                    <nav class="hidden md:flex items-center gap-4 text-sm font-medium">
                        @if (auth()->guest() || auth()->user()->role === 'student')
                            <a href="{{ route('menu.index') }}" class="hover:text-orange-600">Food Menu</a>
                        @endif
                        @auth
                            @if (auth()->user()->role === 'student')
                                <a href="{{ route('orders.index') }}" class="hover:text-orange-600">My Orders</a>
                            @elseif (auth()->user()->role === 'vendor')
                                <a href="{{ route('vendor.orders.index') }}" class="hover:text-orange-600">Incoming Orders</a>
                                <a href="{{ route('vendor.food-items.index') }}" class="hover:text-orange-600">My Menu</a>
                                <a href="{{ route('vendor.stall.show') }}" class="hover:text-orange-600">Stall Info</a>
                            @elseif (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-orange-600">Dashboard</a>
                                <a href="{{ route('admin.users.index') }}" class="hover:text-orange-600">Users</a>
                                <a href="{{ route('admin.stalls.index') }}" class="hover:text-orange-600">Stalls</a>
                                <a href="{{ route('admin.categories.index') }}" class="hover:text-orange-600">Categories</a>
                                <a href="{{ route('admin.orders.index') }}" class="hover:text-orange-600">All Orders</a>
                            @endif
                        @endauth
                    </nav>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <span class="text-xs px-2.5 py-1 rounded-full bg-orange-100 text-orange-800 font-semibold uppercase">{{ auth()->user()->role }}</span>
                        <span class="text-sm text-zinc-600 hidden sm:inline">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:button type="submit" size="sm" variant="ghost">Logout</flux:button>
                        </form>
                    @else
                        <flux:button href="{{ route('login') }}" size="sm" variant="ghost">Login</flux:button>
                        <flux:button href="{{ route('register') }}" size="sm" variant="primary">Register</flux:button>
                    @endauth
                </div>
            </div>
        </header>
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (session('status'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-init="setTimeout(() => show = false, 4000)"
                    class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex justify-between items-center"
                >
                    <span>{{ session('status') }}</span>
                    <button type="button" x-on:click="show = false" class="text-emerald-600 font-bold">&times;</button>
                </div>
            @endif
            {{ $slot }}
        </main>
        @livewireScripts
        @fluxScripts
    </body>
</html>
