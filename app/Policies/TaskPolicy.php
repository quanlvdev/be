<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user, int $assignedTo): bool
    {
        return $user->isAdmin() || $user->id === $assignedTo;
    }

    public function view(User $user, Task $task): bool
    {
        return $user->isAdmin() || $task->assigned_to === $user->id;
    }

    public function update(User $user, Task $task, ?int $assignedTo = null): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($task->assigned_to !== $user->id) {
            return false;
        }

        return $assignedTo === null || $assignedTo === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isAdmin() || $task->assigned_to === $user->id;
    }
}
