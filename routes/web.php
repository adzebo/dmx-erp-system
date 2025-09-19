<?php

use Illuminate\Support\Facades\Route;
use App\Models\Task;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-storage', function () {
    $path = storage_path('app/invoices/test.txt');
    file_put_contents($path, 'Hello World');
    return "Written to $path";
});

Route::get('/admin/tasks-json', function () {
    return Task::all()->map(function($task){
        return [
            'id' => $task->id,
            'title' => $task->title,
            'start' => $task->start_at,
            'end' => $task->due_at,
        ];
    });
});
