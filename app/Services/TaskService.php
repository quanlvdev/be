<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Gate;

class TaskService extends Service
{
    public function list(array $filters)
    {
        $query = Task::query()
            ->with('assignee:id,name,email,role');

        if (! $this->user->isAdmin()) {
            $query->where('assigned_to', $this->user->id);
        } elseif (! empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $query->where('title', 'like', $filters['search'].'%');
        }

        $query->orderBy($filters['order_by'] ?? 'created_at', $filters['order_dir'] ?? 'desc');

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): Task
    {
        return Task::query()
            ->create($data)
            ->load('assignee:id,name,email,role');
    }

    public function show(Task $task): Task
    {
        Gate::authorize('view', $task);

        return $task->load('assignee:id,name,email,role');
    }

    public function update(Task $task, array $data): Task
    {
        $assignedTo = isset($data['assigned_to']) ? (int) $data['assigned_to'] : null;

        Gate::authorize('update', [$task, $assignedTo]);

        $task->update($data);

        return $task->refresh()->load('assignee:id,name,email,role');
    }

    public function delete(Task $task): void
    {
        Gate::authorize('delete', $task);

        $task->delete();
    }
}
