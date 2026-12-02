<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\TaskCreated;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    public function index()
    {
        return TaskResource::collection(
            Task::with('project')->paginate(10)
        );
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());
        TaskCreated::dispatch($task);
        return new TaskResource($task);
    }

    public function show(Task $task)
    {
        $task->load('project');
        if (request()->query('include') === 'comments') {
            $task->load('comments.user');
        }
        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->noContent();
    }
}
