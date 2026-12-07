<?php

namespace App\Services;

use App\Models\Task;

/**
 * Service: TaskService
 * 
 * Part of the "Service Layer" pattern.
 * Responsible for handling reusable business logic related to tasks.
 * Keeps controllers lean and focused purely on HTTP requests and responses.
 */
class TaskService
{
    /**
     * Create a task record from an array of validated data.
     *
     * @param array $data
     * @return Task
     */
    public function createTask(array $data): Task
    {
        return Task::create($data);
    }
}
