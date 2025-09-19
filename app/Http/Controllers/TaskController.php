<?php

use Illuminate\Support\Facades\Request;
use App\Models\Task;

class TaskController{


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_at' => 'required|date',
            'due_at' => 'required|date|after_or_equal:start_at',
        ]);

        $task = Task::create($validated);

        return response()->json($task); // returns JSON for AJAX
    }
}