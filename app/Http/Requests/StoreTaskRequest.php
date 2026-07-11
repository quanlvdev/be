<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (!$this->filled('assigned_to') || !is_numeric($this->input('assigned_to'))) {
            return true;
        }

        return Gate::allows('create', [Task::class, (int) $this->input('assigned_to')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(Task::STATUSES)],
            'assigned_to' => ['required', 'integer', Rule::exists('users', 'id')],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
