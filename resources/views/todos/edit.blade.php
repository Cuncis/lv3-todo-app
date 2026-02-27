@extends('layouts.app')

@section('title', 'Edit Todo')

@section('content')

    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('todos.index') }}" class="text-sm text-violet-600 hover:underline">← Back</a>
        <h1 class="text-2xl font-bold">Edit Todo</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        {{-- PUT method via hidden field — HTML forms only support GET/POST --}}
        <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span
                        class="text-red-400">*</span></label>
                <input type="text" name="title" value="{{ old('title', $todo->title) }}"
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400
                                              {{ $errors->has('title') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Details <span
                        class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="description" rows="3"
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400
                                                 {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">{{ old('description', $todo->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due date <span
                        class="text-gray-400 font-normal">(optional)</span></label>
                <input type="date" name="due_date"
                    value="{{ old('due_date', $todo->due_date ? $todo->due_date->format('Y-m-d') : '') }}"
                    class="w-48 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400
                                                 {{ $errors->has('due_date') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('due_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                <select name="priority"
                    class="w-48 border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 {{ $errors->has('priority') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    <option value="low" {{ old('priority', $todo->priority) == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', $todo->priority ?? 'medium') == 'medium' ? 'selected' : '' }}>
                        Medium</option>
                    <option value="high" {{ old('priority', $todo->priority) == 'high' ? 'selected' : '' }}>High</option>
                </select>
                @error('priority')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-violet-600 hover:bg-violet-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                    Save Changes
                </button>
                <a href="{{ route('todos.index') }}"
                    class="text-gray-500 hover:text-gray-700 px-4 py-2 rounded-lg border border-gray-300 text-sm transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="mt-6 bg-red-50 border border-red-100 rounded-2xl p-5">
        <p class="text-sm font-semibold text-red-600 mb-3">Danger Zone</p>
        <form action="{{ route('todos.destroy', $todo) }}" method="POST"
            onsubmit="return confirm('Move this todo to trash?')">
            @csrf @method('DELETE')
            <button class="text-sm text-red-500 hover:underline">🗑 Move to Trash</button>
        </form>
    </div>

@endsection