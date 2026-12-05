<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Library') — {{ config('app.name', 'Library System') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-6">
                <a href="{{ route('books.index') }}" class="font-bold text-indigo-700 text-lg tracking-tight">
                    {{ config('app.name', 'Library System') }}
                </a>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('books.index') }}" class="text-slate-600 hover:text-indigo-600">Books</a>
                    @auth
                        <a href="{{ route('borrowings.index') }}" class="text-slate-600 hover:text-indigo-600">Borrowings</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('books.create') }}" class="text-slate-600 hover:text-indigo-600">Add Book</a>
                        @endif
                    @endauth
                </div>
            </div>
            <div class="flex items-center gap-3 text-sm">
                @auth
                    <span class="text-slate-500">{{ auth()->user()->name }}
                        @if(auth()->user()->isAdmin())
                            <span class="ml-1 text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded">Admin</span>
                        @endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-rose-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1.5 rounded-lg font-semibold">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <x-alert />
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        SENG 494 Library System — Phase 2
    </footer>

    @stack('scripts')
</body>
</html>
