@extends('layouts.app')

@section('title', 'My Todos')

@section('content')

    <h1 class="text-3xl font-bold mb-8">My Todos</h1>

    {{-- ===== ACTIVE TODOS ===== --}}
    <section class="mb-10">
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">
            Active — {{ $active->count() }}
        </h2>

        @forelse ($active as $todo)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm px-5 py-4 mb-3 flex items-center gap-4">

                {{-- Checkbox toggle --}}
                <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="w-6 h-6 rounded-full border-2 border-violet-400 hover:bg-violet-100 transition flex-shrink-0"
                        title="Mark complete">
                    </button>
                </form>

                {{-- Title + notes --}}
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate">{{ $todo->title }} @if($todo->priority)
                        <span
                            class="ml-2 text-xs px-2 py-0.5 rounded-full {{ $todo->priority == 'high' ? 'bg-red-100 text-red-600' : ($todo->priority == 'low' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600') }}">{{ ucfirst($todo->priority) }}</span>
                    @endif
                    </p>
                    @if ($todo->description)
                        <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $todo->description }}</p>
                    @endif
                    @if ($todo->due_date)
                        <p class="text-xs text-violet-600 mt-0.5">Due: {{ $todo->due_date->format('M j, Y') }}</p>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('todos.edit', $todo) }}" class="text-xs text-violet-600 hover:underline">Edit</a>

                    <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                        onsubmit="return confirm('Move to trash?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-red-400 hover:underline">Delete</button>
                    </form>
                </div>

            </div>
        @empty
            <p class="text-gray-400 text-sm py-4 text-center">No active todos. Add one above! 🎉</p>
        @endforelse
    </section>

    {{-- ===== COMPLETED TODOS ===== --}}
    @if ($done->count())
        <section class="mb-10">
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">
                Completed — {{ $done->count() }}
            </h2>

            @foreach ($done as $todo)
                <div
                    class="bg-white rounded-xl border border-slate-200 shadow-sm px-5 py-4 mb-3 flex items-center gap-4 opacity-60">

                    {{-- Checkbox toggle (checked state) --}}
                    <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-6 h-6 rounded-full bg-violet-500 border-2 border-violet-500 flex items-center justify-center hover:bg-violet-600 transition flex-shrink-0"
                            title="Mark incomplete">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </form>

                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-500 line-through truncate">{{ $todo->title }}</p>
                        @if ($todo->description)
                            <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $todo->description }}</p>
                        @endif
                        @if ($todo->due_date)
                            <p class="text-xs text-violet-600 mt-0.5">Due: {{ $todo->due_date->format('M j, Y') }}</p>
                        @endif
                    </div>

                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Move to trash?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-red-400 hover:underline">Delete</button>
                    </form>

                </div>
            @endforeach
        </section>
    @endif

    {{-- ===== TRASH ===== --}}
    @if ($trashed->count())
        <section>
            <h2 class="text-sm font-semibold text-red-400 uppercase tracking-wider mb-3">
                🗑 Trash — {{ $trashed->count() }}
            </h2>

            @foreach ($trashed as $todo)
                <div class="bg-red-50 rounded-xl border border-red-100 px-5 py-4 mb-3 flex items-center gap-4">

                    <div class="flex-1">
                        <p class="text-gray-400 text-sm line-through truncate">{{ $todo->title }}</p>
                        @if ($todo->description)
                            <p class="text-xs text-gray-400 mt-0.5 line-through truncate">{{ $todo->description }}</p>
                        @endif
                        @if ($todo->due_date)
                            <p class="text-xs text-violet-600 mt-0.5">Due: {{ $todo->due_date->format('M j, Y') }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        {{-- Restore --}}
                        <form action="{{ route('todos.restore', $todo->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="text-xs text-green-600 hover:underline">Restore</button>
                        </form>

                        {{-- Permanent delete --}}
                        <form action="{{ route('todos.forceDelete', $todo->id) }}" method="POST"
                            onsubmit="return confirm('Permanently delete? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 font-semibold hover:underline">Delete Forever</button>
                        </form>
                    </div>

                </div>
            @endforeach
        </section>
    @endif

@endsection