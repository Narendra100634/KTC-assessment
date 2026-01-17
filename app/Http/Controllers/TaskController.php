<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::with('activities')->orderBy('id', 'ASC')->get();
        return view('practical.master.tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {
        $task = new Task();
        return view('practical.master.tasks.form', compact('task'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        Task::create($validated);
        return redirect()->route('task.index')->with('success', 'Task created successfully.');
    }  

    public function edit(Task $task)
    {
        return view('practical.master.tasks.form', compact('task'));
    }



    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',      
            'status' => 'required|in:0,1',
        ]);
        $task->update($validated);
        return redirect()->route('task.index')->with('success', 'Task updated successfully.');
    }
}
