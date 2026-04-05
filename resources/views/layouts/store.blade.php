<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shop') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased min-h-screen bg-store-beige text-orange-950">
    <header class="sticky top-0 z-40 border-b border-orange-200/80 bg-orange-50/95 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-14 items-center justify-between">
                <a href="{{ route('store.index') }}" class="flex items-center gap-2 font-bold text-lg tracking-tight text-orange-900">
                    <span class="inline-block h-7 w-7 rounded-md bg-orange-400 shadow-sm"></span>
                    {{ config('app.name') }}
                </a>
                <nav class="flex flex-wrap items-center gap-4 sm:gap-6">
                    <a href="{{ route('store.index') }}" class="text-sm font-medium text-orange-900/80 hover:text-orange-700">Shop</a>
                    <span class="inline-flex items-center gap-2 text-sm font-medium text-orange-900/80">
                        <a href="{{ route('cart.index') }}" class="hover:text-orange-700">Cart</a>
                        <livewire:cart-badge />
                    </span>
                    @auth
                        <a href="{{ route('account.orders') }}" class="text-sm font-medium text-orange-900/80 hover:text-orange-700">Orders</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-orange-900/80 hover:text-orange-700">Sign out</button>
                        </form>
                    @else
                        <a href="{{ route('auth.google') }}" class="text-sm font-medium text-orange-900/80 hover:text-orange-700">Sign in with Google</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main>
        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 pt-4">
                <p class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800">{{ session('error') }}</p>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-orange-200/80 bg-orange-50/90">
        <div class="max-w-7xl mx-auto px-4 py-8 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-6 text-sm text-orange-800/70">
            <nav class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
                <a href="{{ route('terms') }}" class="font-medium text-orange-900/80 hover:text-orange-700">Terms of Service</a>
                <span class="text-orange-300 hidden sm:inline" aria-hidden="true">·</span>
                <a href="{{ route('privacy') }}" class="font-medium text-orange-900/80 hover:text-orange-700">Privacy Policy</a>
            </nav>
            <span class="text-orange-300 hidden sm:inline" aria-hidden="true">·</span>
            <p class="text-center">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
