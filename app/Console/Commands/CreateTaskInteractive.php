<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';
    protected $description = 'Create a task interactively';

    public function handle(): int
    {
        $title = $this->ask('Enter task title');
        $description = $this->ask('Enter task description');
        $projectId = $this->ask('Enter project ID');
        $dueDate = $this->ask('Enter due date (YYYY-MM-DD)');
        $assignedTo = $this->ask('Enter assignee user ID');
        $status = $this->choice(
            'Choose task status',
            ['new', 'in_progress', 'done'],
            0
        );
        $data = [
            'title' => $title,
            'description' => $description ?: null,
            'project_id' => $projectId,
            'due_date' => $dueDate ?: null,
            'assigned_to' => $assignedTo ?: null,
            'status' => $status,
            'author_id' => 1,
        ];
        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:new,in_progress,done',
            'author_id' => 'required|exists:users,id',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }
        if (!$this->confirm('Do you want to save this task?')) {
            $this->warn('Task creation cancelled');
            return self::SUCCESS;
        }
        $task = Task::create($data);
        TaskCreated::dispatch($task);
        $this->info("Task successfully created. ID: {$task->id}");
        return self::SUCCESS;
    }
}
