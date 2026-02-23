@extends('layouts.app')

@section('title', 'New Todo')

@section('content')

    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('todos.index') }}" class="text-sm text-violet-600 hover:underline">← Back</a>
        <h1 class="text-2xl font-bold">New Todo</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <form action="{{ route('todos.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span
                        class="text-red-400">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="What needs to be done?" autofocus
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400
                                  {{ $errors->has('title') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes <span
                        class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="notes" rows="3" placeholder="Any extra details..."
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400
                                     {{ $errors->has('notes') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-violet-600 hover:bg-violet-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                    Add Todo
                </button>
                <a href="{{ route('todos.index') }}"
                    class="text-gray-500 hover:text-gray-700 px-4 py-2 rounded-lg border border-gray-300 text-sm transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>

@endsection