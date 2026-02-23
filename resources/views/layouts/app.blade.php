<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-gray-800 min-h-screen flex flex-col">

    <header class="bg-white shadow-sm">
        <div class="max-w-2xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('todos.index') }}" class="text-xl font-bold text-violet-600">
                ✅ Todo App
            </a>
            <a href="{{ route('todos.create') }}"
                class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                + New Todo
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-2xl mx-auto w-full px-4 py-10">

        {{-- Flash message --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 rounded-xl px-5 py-3 mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-sm text-gray-400 py-6">
        &copy; {{ date('Y') }} Todo App — Laravel 12
    </footer>

</body>

</html>