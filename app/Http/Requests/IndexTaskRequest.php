<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in(Task::STATUSES)],
            'assigned_to' => ['sometimes', 'integer', Rule::exists('users', 'id')],
            'search' => ['sometimes', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'order_by' => ['sometimes', Rule::in(['created_at', 'due_date', 'status', 'title'])],
            'order_dir' => ['sometimes', Rule::in(['asc', 'desc'])],
        ];
    }

}
