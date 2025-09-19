<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskCalendar extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $view = 'filament.pages.task-calendar';

    // Navigation
    protected static ?string $title = 'Task Calendar';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Tasks & events';

    // Task form data
    public array $taskData = [
        'title' => '',
        'description' => '',
        'start_at' => null,
        'due_at' => null,
    ];

    // Calendar events
    public array $events = [];

    // JS listener to prefill form
    protected $listeners = ['setTaskData'];

    public function mount(): void
    {
        $this->loadEvents();
    }

    protected function loadEvents(): void
    {
        $this->events = Task::all()->map(function ($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->start_at->format('Y-m-d H:i:s'),
                'end' => $task->due_at ? $task->due_at->format('Y-m-d H:i:s') : null,
            ];
        })->toArray();
    }

    // JS can call this to prefill form
    public function setTaskData(array $data): void
    {
        $this->taskData = array_merge($this->taskData, $data);
    }

    protected function getFormSchema(): array
    {
        return [
            // Bind fields directly to array keys
            Forms\Components\TextInput::make('taskData.title')->required(),
            Forms\Components\Textarea::make('taskData.description'),
            Forms\Components\DateTimePicker::make('taskData.start_at')->required(),
            Forms\Components\DateTimePicker::make('taskData.due_at'),
        ];
    }

   public function createTask(): void
    {
        $task = Task::create([
            'title'       => $this->taskData['title'] ?? '',
            'description' => $this->taskData['description'] ?? '',
            'start_at'    => $this->taskData['start_at'] ?? now(),
            'due_at'      => $this->taskData['due_at'] ?? now(),
            'user_id'     => Auth::id(),
        ]);

        // Reset form
        $this->taskData = [];

        // Reload events in PHP
        $this->loadEvents();

        // Dispatch event for JS
        $this->dispatch('taskCreated');

        // Close modal
        $this->dispatch('close-modal', id: 'createTaskModal');
    }

    public function getEvents()
    {
        $this->loadEvents();
        return $this->events;
    }

}
