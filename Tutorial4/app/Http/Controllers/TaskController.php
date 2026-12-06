<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $taskQuery = Gate::allows('view-all-tasks')
            ? Task::with('user')->latest()
            : Task::with('user')->where('user_id', $request->user()->id)->latest();

        $countQuery = clone $taskQuery;
        $status = $request->query('status');

        if (in_array($status, ['pending', 'in_progress', 'completed'], true)) {
            $taskQuery->where('status', $status);
        }

        $tasks = $taskQuery->get();
        $statusCounts = [
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'in_progress' => (clone $countQuery)->where('status', 'in_progress')->count(),
            'completed' => (clone $countQuery)->where('status', 'completed')->count(),
        ];

        return view("tasks.index", compact('tasks', 'statusCounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("tasks.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        return view('tasks.show', compact("task"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        $task->update($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with("success", "Task deleted successfully.");
    }

    private function denyRedirect(Task $task): ?RedirectResponse
    {
        $response = Gate::inspect('manage-task', $task);

        return $response->denied()
            ? redirect()->route('tasks.index')->with('error', $response->message())
            : null;
    }
}
