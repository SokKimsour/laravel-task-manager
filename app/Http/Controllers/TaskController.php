<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\StoreTaskReguest;
use App\Services\TaskService;
/**
 * Controller: TaskController
 * 
 * Handles all HTTP endpoints relating to Tasks (Listing, Creating, Editing, Updating, Deleting).
 * Belongs to the "C" (Controller) in MVC.
 * Acts as the coordinator between incoming requests, models/database queries, and view responses.
 */
class TaskController extends Controller
{
    /**
     * Display a listing of tasks owned by the currently authenticated user.
     * 
     * Handles: GET /tasks (Route: tasks.index)
     */
    public function index(Request $request)
    {
        // Fetch only tasks that belong to the logged-in user through the relationship
        $tasks = $request->user()->tasks()->latest()->paginate(10);

        // Render resources/views/tasks/index.blade.php and pass the $tasks variable to it
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task.
     * 
     * Handles: GET /tasks/create (Route: tasks.create)
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task in database.
     * 
     * Handles: POST /tasks (Route: tasks.store)
     * 
     * Note: StoreTaskReguest validates the request before this method is executed.
     * If validation fails, Laravel automatically redirects back with errors.
     */
    public function store(StoreTaskReguest $request, TaskService $taskService)
    {
        // Retrieve sanitized & validated input
        $validated = $request->validated();

        // Create the task linked directly to the authenticated user ($user->tasks()->create())
        // This automatically sets 'user_id' to the current user's ID
        $request->user()->tasks()->create($validated);

        // Redirect back to the task list with a temporary success flash message
        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Show the form for editing an existing task.
     * 
     * Handles: GET /tasks/{task}/edit (Route: tasks.edit)
     */
    public function edit(Request $request, Task $task)
    {
        // Security check: ensure the task being edited belongs to the current user.
        // If the task belongs to another user, findOrFail throws a 404 Not Found exception.
        $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified task in database.
     * 
     * Handles: PUT/PATCH /tasks/{task} (Route: tasks.update)
     */
    public function update(Request $request, Task $task)
    {
        // Authorize ownership: fail if the task is not owned by the authenticated user
        $task = $request->user()
            ->tasks()
            ->findOrFail($task->id);

        // Validate updated fields
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed',
        ]);

        // Update the task attributes in database
        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified task from database.
     * 
     * Handles: DELETE /tasks/{task} (Route: tasks.destroy)
     */
    public function destroy(Request $request, Task $task)
    {
        // Authorize ownership: fail if the task is not owned by the authenticated user
        $task = $request->user()
            ->tasks()
            ->findOrFail($task->id);

        // Delete record from database
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }
}
