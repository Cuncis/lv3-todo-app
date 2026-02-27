<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $active = Todo::active()->get();
        $done = Todo::done()->get();

        $trashed = Todo::onlyTrashed()->latest()->get();

        return view('todos.index', compact('active', 'done', 'trashed'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high'
        ]);

        Todo::create($validated);

        return redirect()->route('todos.index')->with('success', '✅ Todo added!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high'
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', '✅ Todo updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', '🗑️ Todo moved to trash.');
    }

    public function toggle(Todo $todo)
    {
        $todo->update(['completed' => !$todo->completed]);

        return redirect()->route('todos.index')->with(
            'success',
            $todo->completed ? '✅ Todo marked as done!' : '🔄 Todo marked as active!'
        );
    }

    public function restore($id)
    {
        $todo = Todo::onlyTrashed()->findOrFail($id);
        $todo->restore();

        return redirect()->route('todos.index')->with('success', '♻️ Todo restored!');
    }

    public function forceDelete($id)
    {
        $todo = Todo::onlyTrashed()->findOrFail($id);
        $todo->forceDelete();

        return redirect()->route('todos.index')->with('success', '❌ Todo permanently deleted!');
    }
}
