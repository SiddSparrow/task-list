<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * List.
     */
    public function index(Request $request)
    {
        $query = Task::query();
        
        // Filtro por status
        if ($request->has('status')) {
            if ($request->status === 'completed') {
                $query->where('is_completed', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_completed', false);
            }
        }
        
        // Busca
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Ordenação
        $query->orderBy('is_completed')
              ->orderBy('created_at', 'desc');
        
        $tasks = $query->paginate(12);
        
        // Estatísticas
        $completedCount = Task::where('is_completed', true)->count();
        $pendingCount = Task::where('is_completed', false)->count();
        
        return view('tasks.index', compact('tasks', 'completedCount', 'pendingCount'));
    }

    /**
     * Create form.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Create.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'boolean',
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_completed' => $validated['is_completed'] ?? false,
        ]);

        return redirect()->route('tasks.show', $task->id)
            ->with('success', 'Tarefa criada com sucesso!');
    }

    /**
     * read.
     */
    public function show($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.show', compact('task'));
    }

    /**
     * edit form.
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update.
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'boolean',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task->id)
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    /**
     * Delete.
     */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tarefa excluída com sucesso!');
    }
    
    /**
     * Toggle task completion status.
     */
    public function toggle($id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'is_completed' => !$task->is_completed
        ]);

        return back()->with('success', 
            $task->is_completed 
                ? 'Tarefa marcada como concluída!' 
                : 'Tarefa reaberta!'
        );
    }
}